<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Models\Activity;
use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotificationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($data)
    {
        $currentUsername = session('username');
        $user = User::find($currentUsername);
        $userId = $user->id;

        $filter = request()->get('filter', 'all');

        $notificationsQuery = Activity::with(['user', 'actor', 'card', 'board'])
            ->where('user_id', $userId)
            ->where('user_create', '!=', $currentUsername) // Don't show user their own actions
            ->where('isactive', '1');

        if ($filter === 'unread') {
            $notificationsQuery->where('is_read', false);
        } elseif ($filter === 'read') {
            $notificationsQuery->where('is_read', true);
        } elseif ($filter === 'card') {
            $notificationsQuery->whereIn('action', [
                'card_created', 'card_updated', 'card_moved', 'card_deleted',
                'comment_added', 'comment_updated', 'comment_deleted', 'attachment_added',
            ]);
        } elseif ($filter === 'board') {
            $notificationsQuery->whereIn('action', [
                'board_created', 'board_updated', 'list_created', 'list_updated', 'list_deleted',
            ]);
        }

        $notificationsQuery->orderBy('created_at', 'desc');
        $data['notifications'] = $notificationsQuery->paginate(15);

        return view($data['url'], $data);
    }

    /**
     * Handle show method for detail view or specific actions
     */
    public function show($data)
    {
        $action = $data;

        // Initialize view data array and get required layout variables
        $viewData = [];

        // Get user login information (required for layout)
        $viewData['user_login'] = User::find(session('username'));

        // Get multiple rules
        $users_rules = array_map('trim', explode(',', $viewData['user_login']->idroles));
        $viewData['users_rules'] = $users_rules;

        // Get data table sys_app (required for layout)
        $viewData['setup_app'] = DB::table('sys_app')->where('isactive', '1')->first();

        // Query gmenu (required for layout)
        $viewData['gmenu'] = DB::table('sys_gmenu')
            ->join('sys_auth', 'sys_gmenu.gmenu', '=', 'sys_auth.gmenu')
            ->whereIn('sys_auth.idroles', $users_rules)
            ->where('sys_gmenu.isactive', '1')
            ->select('sys_gmenu.*')
            ->distinct()
            ->orderBy('urut')
            ->get();

        // Get menu information for layout
        $menu = DB::table('sys_dmenu')
            ->join('sys_gmenu', 'sys_gmenu.gmenu', '=', 'sys_dmenu.gmenu')
            ->where('sys_dmenu.url', 'notifications')
            ->where('sys_dmenu.isactive', '1')
            ->select('sys_gmenu.name as gname', 'sys_dmenu.name as dname', 'sys_dmenu.dmenu', 'sys_gmenu.gmenu')
            ->first();

        if ($menu) {
            $viewData['title_group'] = $menu->gname;
            $viewData['title_menu'] = $menu->dname;
            $viewData['dmenu'] = $menu->dmenu;
            $viewData['gmenuid'] = $menu->gmenu;
        } else {
            $viewData['title_group'] = 'System';
            $viewData['title_menu'] = 'Notifications';
            $viewData['dmenu'] = 'notifx';
            $viewData['gmenuid'] = 'blankx';
        }

        // Set additional required variables
        $viewData['url_menu'] = 'notifications';
        $viewData['title'] = '';

        // Check if this is mark-read action
        if (request()->isMethod('post') && request()->has('action') && request()->get('action') === 'mark_read') {
            return $this->markAsRead(request(), $action);
        }

        // Check if this is mark-all-read action
        if (request()->isMethod('post') && $action === 'mark-all-read') {
            return $this->markAllAsRead(request());
        }

        // Check if this is delete action
        if (request()->isMethod('delete')) {
            return $this->destroy($action);
        }

        // Otherwise, show notification detail
        $user = Auth::user();
        $userId = $user->id;

        $notification = Activity::with(['user', 'actor', 'board', 'card'])
            ->where('id', $action)
            ->where(function ($query) use ($userId) {
                $query->whereHas('board', function ($boardQuery) use ($userId) {
                    $boardQuery->whereExists(function ($subQuery) use ($userId) {
                        $subQuery->select(DB::raw(1))
                            ->from('board_user')
                            ->whereColumn('board_user.board_id', 'boards.id')
                            ->where('board_user.user_id', $userId)
                            ->where('board_user.isactive', '1');
                    });
                })
                    ->orWhere('user_id', $userId);
            })
            ->firstOrFail();

        return view('pages.notifications.show', $data)->with('notification', $notification);
    }

    /**
     * Handle store method for POST requests
     */
    public function store($data)
    {
        // Handle AJAX mark as read request
        if (request()->ajax() && request()->has('action') && request()->get('action') === 'mark_read') {
            return $this->markAsRead(request(), $data);
        }

        // Handle AJAX mark all as read request
        if (request()->ajax() && request()->has('action') && request()->get('action') === 'mark_all_read') {
            return $this->markAllAsRead(request());
        }

        // Handle mark-all-read action
        if ($data === 'mark-all-read') {
            return $this->markAllAsRead(request());
        }

        // Default store for creating new notifications
        return $this->storeNotification(request());
    }

    /**
     * Store a newly created notification.
     */
    public function storeNotification(Request $request)
    {
        // This method will be used by other controllers to create notifications
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'board_id' => 'nullable|exists:boards,id',
            'card_id' => 'nullable|exists:cards,id',
            'action' => 'required|string',
            'description' => 'required|string',
            'data' => 'nullable|json',
        ]);

        $activity = Activity::create([
            'user_id' => $data['user_id'],
            'board_id' => $data['board_id'] ?? null,
            'card_id' => $data['card_id'] ?? null,
            'action' => $data['action'],
            'description' => $data['description'],
            'data' => $data['data'] ?? null,
            'user_create' => Auth::user()->username ?? 'system',
            'user_update' => '',
        ]);

        // kirim email
        self::sendEmailNotification($activity);

        return response()->json([
            'success' => true,
            'message' => 'Notification created successfully',
            'activity' => $activity,
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        $user = Auth::user();

        $notification = Activity::findOrFail($id);

        // Update notification as read (you might want to add a read_at field to activities table)
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
            'user_update' => $user->username,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
        ]);
    }

    /**
     * Mark notification as read via API
     */
    public function markAsReadAPI($id)
    {
        try {
            // Debug session information
            $allSessionData = session()->all();
            $currentUsername = session('username');

            Log::info('markAsReadAPI Debug:', [
                'notification_id' => $id,
                'session_username' => $currentUsername,
                'all_session_keys' => array_keys($allSessionData),
                'session_id' => session()->getId(),
            ]);

            if (! $currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated - session username not found',
                    'debug' => [
                        'session_keys' => array_keys($allSessionData),
                        'session_id' => session()->getId(),
                    ],
                ], 401);
            }

            // Find notification first to see what we're working with
            $notification = Activity::where('id', $id)
                ->where('isactive', '1')
                ->first();

            if (! $notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found',
                ], 404);
            }

            // Check if already read
            if ($notification->is_read) {
                return response()->json([
                    'success' => true,
                    'message' => 'Notification already marked as read',
                    'notification_id' => $id,
                    'already_read' => true,
                ]);
            }

            // Update notification as read with proper field names
            $updateData = [
                'is_read' => 1, // Use 1 instead of true for better database compatibility
                'read_at' => now(),
                'user_update' => $currentUsername,
            ];

            $updated = $notification->update($updateData);

            // Verify the update worked
            $verifyNotification = Activity::find($id);

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read successfully',
                'notification_id' => $id,
                'updated' => $updated,
                'is_read_after_update' => $verifyNotification->is_read,
                'read_at' => $verifyNotification->read_at,
            ]);

        } catch (\Exception $e) {
            Log::error('Error in markAsReadAPI: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error marking notification as read: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark all notifications as read for current user
     */
    public function markAllAsRead(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;

        Activity::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhereHas('board', function ($boardQuery) use ($userId) {
                    $boardQuery->whereExists(function ($subQuery) use ($userId) {
                        $subQuery->select(DB::raw(1))
                            ->from('board_user')
                            ->whereColumn('board_user.board_id', 'boards.id')
                            ->where('board_user.user_id', $userId)
                            ->where('board_user.isactive', '1');
                    });
                });
        })
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'user_update' => $user->username,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read',
        ]);
    }

    /**
     * Handle delete method for DELETE requests
     */
    public function delete($data)
    {
        return $this->destroy($data);
    }

    public function destroy($data)
    {
        try {
            // Get notification ID from data array (MSJ Framework pattern)
            $id = $data['idencrypt'];

            // Get current user using session (same as MSJ Framework pattern)
            $currentUsername = session('username');
            if (! $currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $user = User::find($currentUsername);
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                ], 404);
            }

            $userId = $user->id;

            // Find notification that belongs to current user
            $notification = Activity::where('id', $id)
                ->where('user_id', $userId)
                ->where('isactive', '1')
                ->first();

            if (! $notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found or not authorized',
                ], 404);
            }

            // Soft delete by setting isactive to '0'
            $notification->update([
                'isactive' => '0',
                'user_update' => $currentUsername,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification deleted successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting notification: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete notification via direct route (for AJAX calls)
     */
    public function deleteNotification($id)
    {
        try {
            // Get current user using session (same as MSJ Framework pattern)
            $currentUsername = session('username');
            if (! $currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $user = User::find($currentUsername);
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                ], 404);
            }

            $userId = $user->id;

            // Find notification that belongs to current user
            $notification = Activity::where('id', $id)
                ->where('user_id', $userId)
                ->where('isactive', '1')
                ->first();

            if (! $notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found or not authorized',
                ], 404);
            }

            // Soft delete by setting isactive to '0'
            $notification->update([
                'isactive' => '0',
                'user_update' => $currentUsername,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification deleted successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting notification: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadCount()
    {
        try {
            // Get current user using session (same as other MSJ methods)
            $currentUsername = session('username');
            if (! $currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                    'count' => 0,
                ]);
            }

            $user = User::find($currentUsername);
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                    'count' => 0,
                ]);
            }

            $userId = $user->id;

            // Count unread notifications
            $count = Activity::where('user_id', $userId)
                ->where('user_create', '!=', $currentUsername)
                ->where('is_read', false)
                ->where('isactive', '1')
                ->count();

            return response()->json([
                'success' => true,
                'count' => $count,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error getting unread count: '.$e->getMessage(),
                'count' => 0,
            ]);
        }
    }

    /**
     * Get recent notifications for topbar dropdown.
     */
    public function getRecentNotifications(Request $request)
    {
        try {
            $currentUsername = session('username');
            if (! $currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                    'items' => [],
                    'unread_count' => 0,
                ], 401);
            }

            $user = User::find($currentUsername);
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                    'items' => [],
                    'unread_count' => 0,
                ], 404);
            }

            $userId = $user->id;
            $limit = max(1, min((int) $request->query('limit', 8), 20));
            $unreadOnly = $request->boolean('unread_only', true);

            $notificationsQuery = Activity::with(['actor', 'board:id,title,enable_mis', 'card:id,title'])
                ->where('user_id', $userId)
                ->where('user_create', '!=', $currentUsername)
                ->where('isactive', '1');

            if ($unreadOnly) {
                $notificationsQuery->where('is_read', false);
            }

            $notifications = $notificationsQuery
                ->orderByDesc('created_at')
                ->limit($limit)
                ->get();

            $items = $notifications->map(function ($notification) {
                $actorName = NotificationHelper::getDisplayName($notification->actor);
                $description = $notification->description
                    ?: NotificationHelper::getActionText($notification->action).' '.($notification->card?->title ?? $notification->board?->title ?? '');
                $boardShowBase = ($notification->board && (int) $notification->board->enable_mis === 1)
                    ? url('misintern/show')
                    : url('boards/show');
                $targetUrl = $notification->board_id
                    ? $boardShowBase.'/'.$notification->board_id.($notification->card_id ? '?auto_open_card='.$notification->card_id : '')
                    : url('notifications');

                return [
                    'id' => $notification->id,
                    'is_read' => (bool) $notification->is_read,
                    'actor_name' => $actorName ?: 'Sistem',
                    'actor_initial' => strtoupper(substr(($actorName ?: 'S'), 0, 1)),
                    'actor_image' => $notification->actor && $notification->actor->image ? asset('/storage/'.$notification->actor->image) : null,
                    'action' => $notification->action,
                    'description' => strip_tags(NotificationHelper::formatDescription($description, $notification->actor)),
                    'target' => $notification->card?->title ?? $notification->board?->title ?? 'Aktivitas',
                    'board_name' => $notification->board?->title ?? null,
                    'created_at_human' => $notification->created_at ? $notification->created_at->diffForHumans() : '',
                    'target_url' => $targetUrl,
                ];
            })->values();

            $unreadCount = Activity::where('user_id', $userId)
                ->where('user_create', '!=', $currentUsername)
                ->where('is_read', false)
                ->where('isactive', '1')
                ->count();

            return response()->json([
                'success' => true,
                'items' => $items,
                'unread_count' => $unreadCount,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error getting recent notifications: '.$e->getMessage(),
                'items' => [],
                'unread_count' => 0,
            ], 500);
        }
    }

    /**
     * Get unread notifications count for API
     */

    /**
     * Helper method to mark notifications as read
     */
    private function markNotificationsAsRead($userId)
    {
        // This could be customized based on your business logic
        // For now, we'll mark them as read when user visits notifications page
    }

    /**
     * Static method to create notification (to be called from other controllers)
     */
    public static function createNotification($userId, $action, $description, $boardId = null, $cardId = null, $data = null)
    {
        try {
            // Use session username for MSJ Framework compatibility
            $currentUsername = session('username') ?? 'system';

            // Generate proper description based on action and data
            $finalDescription = $description;

            if ($action === 'member_added' && $data && isset($data['member_name'])) {
                $finalDescription = $data['member_name'].' telah ditambahkan sebagai anggota pada card ini';
            } elseif ($action === 'member_removed' && $data && isset($data['member_name'])) {
                $finalDescription = $data['member_name'].' telah dihapus dari card ini';
            }

            $notification = Activity::create([
                'user_id' => $userId,
                'board_id' => $boardId,
                'card_id' => $cardId,
                'action' => $action,
                'description' => $finalDescription,
                'data' => $data ? json_encode($data) : null,
                'is_read' => false,
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => '',
            ]);

            // kirim email
            if ($notification) {
                self::sendEmailNotification($notification);
            }

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating notification: '.$e->getMessage());
            Log::error('Stack trace: '.$e->getTraceAsString());

            return null;
        }
    }

    /**
     * Create notification for board activities
     */
    public static function createBoardNotification($userId, $boardId, $action, $description = null)
    {
        try {
            $currentUsername = session('username') ?? 'system';

            $notification = Activity::create([
                'user_id' => $userId,
                'board_id' => $boardId,
                'card_id' => null,
                'action' => $action,
                'description' => $description ?? "Board activity: $action",
                'data' => null,
                'is_read' => false,
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => '',
            ]);

            // kirim email
            if ($notification) {
                self::sendEmailNotification($notification);
            }

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating board notification: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Create notification for card activities
     */
    public static function createCardNotification($userId, $cardId, $boardId, $action, $description = null)
    {
        try {
            $currentUsername = session('username') ?? 'system';

            $notification = Activity::create([
                'user_id' => $userId,
                'board_id' => $boardId,
                'card_id' => $cardId,
                'action' => $action,
                'description' => $description ?? "Card activity: $action",
                'data' => null,
                'is_read' => false,
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => '',
            ]);

            // kirim email
            if ($notification) {
                self::sendEmailNotification($notification);
            }

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating card notification: '.$e->getMessage());

            return null;
        }
    }

    // Tambahkan helper untuk kirim email berbasis Activity
    private static function sendEmailNotification(Activity $activity): void
    {
        try {
            // Penerima: cari berdasarkan kolom id
            $recipient = \App\Models\User::where('id', $activity->user_id)->first();
            if (! $recipient || ! filter_var($recipient->email, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            // Don't send email if recipient is the same as the actor (user's own action)
            if ($recipient->username === $activity->user_create) {
                return;
            }

            // For card-related activities, check if user should receive notification
            // User member hanya dapat notif untuk card yang dia jadi member (kecuali admin board)
            if ($activity->card_id && $activity->board_id) {
                // Check if user is a board admin
                $isBoardAdmin = DB::table('board_user')
                    ->where('board_id', $activity->board_id)
                    ->where('user_id', $recipient->id)
                    ->where('role_in_board', 'admin')
                    ->where('isactive', '1')
                    ->exists();

                // If not admin, check if user is a member of the card
                if (!$isBoardAdmin) {
                    $isCardMember = DB::table('card_user')
                        ->where('card_id', $activity->card_id)
                        ->where('user_id', $recipient->id)
                        ->where('isactive', '1')
                        ->exists();

                    // Skip email if user is not a card member and not board admin
                    if (!$isCardMember) {
                        return;
                    }
                }
            }

            $boardName = optional($activity->board)->title ?? optional($activity->board)->name;
            $cardTitle = optional($activity->card)->title;

            // Aktor disimpan sebagai username
            $actor = $activity->user_create ? \App\Models\User::find($activity->user_create) : null;
            $actorName = $actor
                ? trim(($actor->firstname ?? '').' '.($actor->lastname ?? '')) ?: ($actor->username ?? 'User')
                : 'System';

            $subject = 'Aktivitas: '.self::humanizeAction($activity->action);
            $title = self::titleFromAction($activity->action, $boardName, $cardTitle);
            $actionUrl = url('/dashboard');

            $recipient->notify(new \App\Notifications\ActivityNotification([
                'action' => $activity->action, // Add action type for preference checking
                'subject' => $subject,
                'title' => $title,
                'message' => $activity->description,
                'action_text' => 'Buka Dashboard',
                'action_url' => $actionUrl,
                'board_name' => $boardName,
                'card_title' => $cardTitle,
                'actor_name' => $actorName,
            ]));
        } catch (\Throwable $e) {
            Log::error('Failed sending activity email: '.$e->getMessage(), ['activity_id' => $activity->id ?? null]);
        }
    }

    private static function humanizeAction(string $action): string
    {
        $map = [
            'card_created' => 'Card dibuat',
            'card_updated' => 'Card diperbarui',
            'card_moved' => 'Card dipindah',
            'card_deleted' => 'Card dihapus',
            'comment_added' => 'Komentar baru',
            'comment_updated' => 'Komentar diperbarui',
            'comment_deleted' => 'Komentar dihapus',
            'attachment_added' => 'Lampiran ditambahkan',
            'board_created' => 'Board dibuat',
            'board_updated' => 'Board diperbarui',
            'list_created' => 'List dibuat',
            'list_updated' => 'List diperbarui',
            'list_deleted' => 'List dihapus',
            'user_mentioned' => 'Anda disebut',
            'member_added' => 'Anggota ditambahkan',
            'member_removed' => 'Anggota dihapus',
        ];

        return $map[$action] ?? ucfirst(str_replace('_', ' ', $action));
    }

    private static function titleFromAction(string $action, ?string $boardName, ?string $cardTitle): string
    {
        $base = self::humanizeAction($action);
        if ($cardTitle) {
            return $base.' • '.$cardTitle;
        }
        if ($boardName) {
            return $base.' • '.$boardName;
        }

        return $base;
    }

    /**
     * Extract mentions from content and send notifications
     */
    public static function processMentions($content, $cardId, $boardId, $authorId, $commentId = null)
    {
        try {
            $mentions = self::extractMentions($content);
            $notifiedUsers = [];

            if (empty($mentions)) {
                return $notifiedUsers;
            }

            $card = Card::with(['users', 'user'])->find($cardId);
            $author = User::find($authorId);

            if (! $card || ! $author) {
                return $notifiedUsers;
            }

            $authorName = trim($author->firstname.' '.$author->lastname);
            $cardTitle = $card->title;
            $isCardCreator = $card->user_id == $authorId;

            foreach ($mentions as $mention) {
                $user = self::findUserByMention($mention);

                if ($user && $user->id !== $authorId) {
                    // Check if user has access to the board
                    $hasAccess = User::whereHas('boards', function ($query) use ($boardId) {
                        $query->where('board_id', $boardId)
                            ->where('board_user.isactive', '1');
                    })->where('id', $user->id)->exists();

                    if ($hasAccess && ! in_array($user->id, $notifiedUsers)) {
                        // Check if user is already a member of the card
                        $isCardMember = $card->users()->where('user_id', $user->id)->exists();

                        // If user is not a card member and the author is the card creator,
                        // automatically add them as a member
                        if (! $isCardMember && $isCardCreator) {
                            try {
                                $card->users()->attach($user->id, [
                                    'isactive' => '1',
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                // Create member_added notification
                                self::createNotification(
                                    $user->id,
                                    'member_added',
                                    $user->firstname.' '.$user->lastname.' telah ditambahkan sebagai anggota pada card ini',
                                    $boardId,
                                    $cardId,
                                    [
                                        'member_id' => $user->id,
                                        'member_name' => $user->firstname.' '.$user->lastname,
                                        'added_by' => $authorName,
                                        'auto_added' => true,
                                        'reason' => 'mentioned_by_creator',
                                    ]
                                );

                                Log::info("Auto-added user {$user->id} to card {$cardId} because they were mentioned by creator");
                            } catch (\Exception $e) {
                                Log::error("Failed to auto-add user {$user->id} to card {$cardId}: ".$e->getMessage());
                            }
                        }

                        // Create mention notification
                        self::createNotification(
                            $user->id,
                            'user_mentioned',
                            $authorName.' menyebut Anda dalam komentar pada card "'.$cardTitle.'"',
                            $boardId,
                            $cardId,
                            [
                                'author_id' => $authorId,
                                'author_name' => $authorName,
                                'comment_id' => $commentId,
                                'mentioned_user' => $user->firstname.' '.$user->lastname,
                                'card_title' => $cardTitle,
                                'auto_added_as_member' => (! $isCardMember && $isCardCreator),
                            ]
                        );

                        $notifiedUsers[] = $user->id;
                    }
                }
            }

            return $notifiedUsers;
        } catch (\Exception $e) {
            Log::error('Error processing mentions: '.$e->getMessage());

            return [];
        }
    }

    /**
     * Extract mentions from content (@username format)
     */
    private static function extractMentions($content)
    {
        preg_match_all('/@([a-zA-Z0-9_.-]+)/', $content, $matches);

        return $matches[1] ?? [];
    }

    /**
     * Find user by mention (support multiple lookup methods)
     */
    private static function findUserByMention($mention)
    {
        // Try to find by username first
        $user = User::where('username', $mention)->first();

        if (! $user) {
            // Try to find by email prefix (before @)
            $user = User::where('email', 'like', $mention.'@%')->first();
        }

        if (! $user) {
            // Try to find by first name or last name
            $user = User::where(function ($query) use ($mention) {
                $query->where('firstname', 'like', '%'.$mention.'%')
                    ->orWhere('lastname', 'like', '%'.$mention.'%');
            })->first();
        }

        return $user;
    }

    /**
     * Format content with mention highlights for display
     */
    public static function formatMentionsInContent($content)
    {
        return preg_replace_callback('/@([a-zA-Z0-9_.-]+)/', function ($matches) {
            $mention = $matches[1];
            $user = self::findUserByMention($mention);

            if ($user) {
                $displayName = trim($user->firstname.' '.$user->lastname);

                return '<span class="mention" data-user-id="'.$user->id.'" title="'.$displayName.'">@'.$mention.'</span>';
            }

            return $matches[0]; // Return original if user not found
        }, $content);
    }

    /**
     * Get notification preferences for the authenticated user
     */
    public function getNotificationPreferences(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'preferences' => $user->getNotificationPreferences()
        ]);
    }

    /**
     * Update notification preferences for the authenticated user
     */
    public function updateNotificationPreferences(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'preferences' => 'required|array',
            'preferences.card_created' => 'boolean',
            'preferences.card_updated' => 'boolean',
            'preferences.card_moved' => 'boolean',
            'preferences.card_deleted' => 'boolean',
            'preferences.comment_added' => 'boolean',
            'preferences.card_assigned' => 'boolean',
            'preferences.due_date' => 'boolean',
        ]);

        $user->notification_preferences = $validated['preferences'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Notification preferences updated successfully',
            'preferences' => $user->getNotificationPreferences()
        ]);
    }
}
