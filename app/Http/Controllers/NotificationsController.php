<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Activity;
use App\Models\User;

class NotificationsController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index($data)
  {
    // Get current user using session (same as PageController)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;

    // Do NOT mark notifications as read when visiting the page
    // Users need to click on individual notifications to mark them as read

    // Debug logging
    Log::info("Getting notifications for user ID: $userId");
    
    // Get paginated notifications for this user
    $notificationsQuery = Activity::with(['user', 'card', 'board'])
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->orderBy('created_at', 'desc');

    // Debug: Log the query
    Log::info("Query: " . $notificationsQuery->toSql());
    Log::info("Total activities for user: " . $notificationsQuery->count());
    
    $data['notifications'] = $notificationsQuery->paginate(15);

    return view($data['url'], $data);
  }    /**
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

        $notification = Activity::with(['user', 'board', 'card'])
            ->where('id', $action)
            ->where(function ($query) use ($userId) {
                $query->whereHas('board', function ($boardQuery) use ($userId) {
                    $boardQuery->whereExists(function ($subQuery) use ($userId) {
                        $subQuery->select(\DB::raw(1))
                                ->from('board_user')
                                ->whereColumn('board_user.board_id', 'boards.id')
                                ->where('board_user.user_id', $userId)
                                ->where('board_user.isactive', '1');
                    });
                })
                ->orWhere('user_id', $userId);
            })
            ->firstOrFail();

        $data = [
            'page_title' => $page_title,
            'sub_menu_id' => $sub_menu_id,
            'menu_header' => $menu_header,
            'sub_menu_header' => $sub_menu_header,
            'content_header' => $content_header
        ];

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
            'data' => 'nullable|json'
        ]);

        $activity = Activity::create([
            'user_id' => $data['user_id'],
            'board_id' => $data['board_id'] ?? null,
            'card_id' => $data['card_id'] ?? null,
            'action' => $data['action'],
            'description' => $data['description'],
            'data' => $data['data'] ?? null,
            'user_create' => Auth::user()->username ?? 'system',
            'user_update' => ''
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification created successfully',
            'activity' => $activity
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
            'user_update' => $user->username
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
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
            
            \Log::info('markAsReadAPI Debug:', [
                'notification_id' => $id,
                'session_username' => $currentUsername,
                'all_session_keys' => array_keys($allSessionData),
                'session_id' => session()->getId()
            ]);
            
            if (!$currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated - session username not found',
                    'debug' => [
                        'session_keys' => array_keys($allSessionData),
                        'session_id' => session()->getId()
                    ]
                ], 401);
            }

            // Find notification first to see what we're working with
            $notification = Activity::where('id', $id)
                ->where('isactive', '1')
                ->first();

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            // Check if already read
            if ($notification->is_read) {
                return response()->json([
                    'success' => true,
                    'message' => 'Notification already marked as read',
                    'notification_id' => $id,
                    'already_read' => true
                ]);
            }

            // Update notification as read with proper field names
            $updateData = [
                'is_read' => 1, // Use 1 instead of true for better database compatibility
                'read_at' => now(),
                'user_update' => $currentUsername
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
                'read_at' => $verifyNotification->read_at
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in markAsReadAPI: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error marking notification as read: ' . $e->getMessage()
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
                'user_update' => $user->username
            ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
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
            if (!$currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $user = User::find($currentUsername);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $userId = $user->id;

            // Find notification that belongs to current user
            $notification = Activity::where('id', $id)
                ->where('user_id', $userId)
                ->where('isactive', '1')
                ->first();

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found or not authorized'
                ], 404);
            }

            // Soft delete by setting isactive to '0'
            $notification->update([
                'isactive' => '0',
                'user_update' => $currentUsername
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting notification: ' . $e->getMessage()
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
            if (!$currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $user = User::find($currentUsername);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $userId = $user->id;

            // Find notification that belongs to current user
            $notification = Activity::where('id', $id)
                ->where('user_id', $userId)
                ->where('isactive', '1')
                ->first();

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found or not authorized'
                ], 404);
            }

            // Soft delete by setting isactive to '0'
            $notification->update([
                'isactive' => '0',
                'user_update' => $currentUsername
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting notification: ' . $e->getMessage()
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
            if (!$currentUsername) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                    'count' => 0
                ]);
            }

            $user = User::find($currentUsername);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                    'count' => 0
                ]);
            }

            $userId = $user->id;

            // Count unread notifications
            $count = Activity::where('user_id', $userId)
                ->where('is_read', false)
                ->where('isactive', '1')
                ->count();

            return response()->json([
                'success' => true,
                'count' => $count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error getting unread count: ' . $e->getMessage(),
                'count' => 0
            ]);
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
            // Log the notification creation attempt
            Log::info("Creating notification - UserID: $userId, Action: $action, Description: $description, BoardID: $boardId, CardID: $cardId");
            
            // Use session username for MSJ Framework compatibility
            $currentUsername = session('username') ?? 'system';
            
            $notification = Activity::create([
                'user_id' => $userId,
                'board_id' => $boardId,
                'card_id' => $cardId,
                'action' => $action,
                'description' => $description,
                'data' => $data ? json_encode($data) : null,
                'is_read' => false,
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => ''
            ]);
            
            Log::info("Notification created successfully with ID: " . $notification->id);
            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating notification: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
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
                'user_update' => ''
            ]);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating board notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create notification for card activities
     */
    public static function createCardNotification($userId, $cardId, $boardId = null, $action, $description = null)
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
                'user_update' => ''
            ]);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating card notification: ' . $e->getMessage());
            return null;
        }
    }
}
