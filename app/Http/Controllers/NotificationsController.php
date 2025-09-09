<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Activity;
use App\Models\User;

class NotificationsController extends Controller
{
    /**
     * Display a listing of the notifications.
     */
    public function index($data = null)
    {
        $user = Auth::user();
        $userId = $user->id;

        // Initialize data array and get required layout variables
        $data = [];
        
        // Get user login information (required for layout)
        $data['user_login'] = User::find(session('username'));
        
        // Get multiple rules
        $users_rules = array_map('trim', explode(',', $data['user_login']->idroles));
        $data['users_rules'] = $users_rules;
        
        // Get data table sys_app (required for layout)
        $data['setup_app'] = DB::table('sys_app')->where('isactive', '1')->first();
        
        // Query gmenu (required for layout)
        $data['gmenu'] = DB::table('sys_gmenu')
            ->join('sys_auth', 'sys_gmenu.gmenu', '=', 'sys_auth.gmenu')
            ->whereIn('sys_auth.idroles', $users_rules)
            ->where('sys_gmenu.isactive', '1')
            ->select('sys_gmenu.*')
            ->distinct()
            ->orderBy('urut')
            ->get();
        
        // Get menu data for title_group
        $menu = DB::table('sys_dmenu')
            ->join('sys_gmenu', 'sys_gmenu.gmenu', '=', 'sys_dmenu.gmenu')
            ->where('sys_dmenu.url', 'notifications')
            ->where('sys_dmenu.isactive', '1')
            ->select('sys_gmenu.name as gname', 'sys_dmenu.name as dname', 'sys_dmenu.dmenu', 'sys_gmenu.gmenu')
            ->first();

        if ($menu) {
            $data['title_group'] = $menu->gname;
            $data['title_menu'] = $menu->dname;
            $data['dmenu'] = $menu->dmenu;
            $data['gmenuid'] = $menu->gmenu;
        } else {
            $data['title_group'] = 'System';
            $data['title_menu'] = 'Notifications';
            $data['dmenu'] = 'notifx';
            $data['gmenuid'] = 'blankx';
        }
        
        // Set additional required variables
        $data['url_menu'] = 'notifications';
        $data['title'] = '';

        // Handle AJAX request for mark as read
        if (request()->ajax() && request()->has('mark_read_id')) {
            return $this->markAsRead(request(), request()->get('mark_read_id'));
        }

        // Handle AJAX request for mark all as read
        if (request()->ajax() && request()->isMethod('post') && request()->has('action') && request()->get('action') === 'mark_all_read') {
            return $this->markAllAsRead(request());
        }

        // Handle AJAX request for delete
        if (request()->ajax() && request()->isMethod('delete')) {
            $id = request()->route()->parameter('action');
            return $this->destroy($id);
        }

        // Get all activities related to user's boards or activities where user is involved
        $notifications = Activity::with(['user', 'board', 'card'])
            ->where(function ($query) use ($userId) {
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
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Mark notifications as read for current user
        $this->markNotificationsAsRead($userId);

        return view('pages.notifications.list', $data)->with('notifications', $notifications);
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
    public function destroy($id)
    {
        $user = Auth::user();
        $userId = $user->id;

        $notification = Activity::where('id', $id)
            ->where(function ($query) use ($userId) {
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
            ->firstOrFail();

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted successfully'
        ]);
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        $userId = $user->id;

        $count = Activity::where(function ($query) use ($userId) {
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
            ->where(function ($query) {
                $query->where('is_read', false)
                      ->orWhereNull('is_read');
            })
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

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
        return Activity::create([
            'user_id' => $userId,
            'board_id' => $boardId,
            'card_id' => $cardId,
            'action' => $action,
            'description' => $description,
            'data' => $data ? json_encode($data) : null,
            'is_read' => false,
            'user_create' => Auth::user()->username ?? 'system',
            'user_update' => ''
        ]);
    }
}
