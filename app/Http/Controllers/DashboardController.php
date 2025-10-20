<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Board;
use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  // public function __construct()
  // {
  //     $this->middleware('auth');
  // }

  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\View\View
   */
  public function index($data)
  {
    // Get current user
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    
    if (!$user) {
        return view($data['url'], $data);
    }

    // Get dashboard statistics
    // First check if user has any board access through board_user table
    $hasUserBoardAccess = DB::table('board_user')
        ->where('user_id', $currentUsername)
        ->where('isactive', '1')
        ->exists();

    if ($hasUserBoardAccess) {
        // Count boards that user has access to via board_user table
        $data['total_boards'] = Board::where('boards.isactive', '1')
            ->whereHas('users', function ($q) use ($currentUsername) {
                $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
            })
            ->count();
    } else {
        // Fallback: count only boards created by user (not including null user_create)
        $data['total_boards'] = Board::where('boards.isactive', '1')
            ->where('boards.user_create', $currentUsername)
            ->count();
    }
    
    // Count cards from accessible boards (only from active lists)
    if ($hasUserBoardAccess) {
        $data['total_cards'] = Card::whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($currentUsername) {
                          $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
                      });
            })
            ->whereHas('list', function($query) {
                // Only count cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->count();
    } else {
        $data['total_cards'] = Card::whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->where('boards.user_create', $currentUsername); // Only boards created by user
            })
            ->whereHas('list', function($query) {
                // Only count cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->count();
    }
    
    // Get overdue cards (only from active lists)
    if ($hasUserBoardAccess) {
        $data['overdue_cards'] = Card::whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($currentUsername) {
                          $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
                      });
            })
            ->whereHas('list', function($query) {
                // Only count cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->format('Y-m-d'))
            ->count();

        // Get most urgent card
        $data['most_urgent_card'] = Card::with(['board'])
            ->whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($currentUsername) {
                          $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
                      });
            })
            ->whereHas('list', function($query) {
                // Only count cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->format('Y-m-d'))
            ->orderBy('due_date', 'asc')
            ->first();
    } else {
        $data['overdue_cards'] = Card::whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->where('boards.user_create', $currentUsername); // Only boards created by user
            })
            ->whereHas('list', function($query) {
                // Only count cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->format('Y-m-d'))
            ->count();

        $data['most_urgent_card'] = Card::with(['board'])
            ->whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->where('boards.user_create', $currentUsername); // Only boards created by user
            })
            ->whereHas('list', function($query) {
                // Only count cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->format('Y-m-d'))
            ->orderBy('due_date', 'asc')
            ->first();
    }

    // Get recent activities
    if ($hasUserBoardAccess) {
        $data['recent_activities'] = Activity::with(['user', 'card', 'board'])
            ->whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($currentUsername) {
                          $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
                      });
            })
            ->where('activities.isactive', '1')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    } else {
        $data['recent_activities'] = Activity::with(['user', 'card', 'board'])
            ->whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->where('boards.user_create', $currentUsername); // Only boards created by user
            })
            ->where('activities.isactive', '1')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    // Get user's cards (only from active lists)
    if ($hasUserBoardAccess) {
        $data['user_cards'] = Card::with(['board', 'list', 'activeUsers'])
            ->whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($currentUsername) {
                          $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
                      });
            })
            ->whereHas('list', function($query) {
                // Only get cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    } else {
        $data['user_cards'] = Card::with(['board', 'list', 'activeUsers'])
            ->whereHas('board', function($query) use ($currentUsername) {
                $query->where('boards.isactive', '1')
                      ->where('boards.user_create', $currentUsername); // Only boards created by user
            })
            ->whereHas('list', function($query) {
                // Only get cards from active lists
                $query->where('lists.isactive', '1');
            })
            ->where('cards.isactive', '1')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    // Get chart data and boards
    if ($hasUserBoardAccess) {
        $boards = Board::where('boards.isactive', '1')
            ->whereHas('users', function ($q) use ($currentUsername) {
                $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
            })
            ->with(['lists' => function($query) {
                // Only get active lists (not archived)
                $query->where('lists.isactive', '1')->orderBy('position');
            }, 'lists.cards' => function($query) {
                // Only get active cards (not archived)
                $query->where('cards.isactive', '1');
            }])
            ->get();

        $data['all_boards'] = Board::where('boards.isactive', '1')
            ->whereHas('users', function ($q) use ($currentUsername) {
                $q->where('users.id', $currentUsername)->where('board_user.isactive', '1');
            })
            ->select('id', 'title')
            ->get();
    } else {
        $boards = Board::where('boards.isactive', '1')
            ->where('boards.user_create', $currentUsername) // Only boards created by user
            ->with(['lists' => function($query) {
                // Only get active lists (not archived)
                $query->where('lists.isactive', '1')->orderBy('position');
            }, 'lists.cards' => function($query) {
                // Only get active cards (not archived)
                $query->where('cards.isactive', '1');
            }])
            ->get();

        $data['all_boards'] = Board::where('boards.isactive', '1')
            ->where('boards.user_create', $currentUsername) // Only boards created by user
            ->select('id', 'title')
            ->get();
    }

    // Generate chart data (only include active lists and active cards)
    $data['chart_data'] = [];
    foreach ($boards as $board) {
        $listData = [];
        foreach ($board->lists as $list) {
            // Only count if list is active
            if ($list->isactive == '1') {
                $listData[$list->title] = $list->cards->count();
            }
        }
        $data['chart_data'][$board->id] = [
            'title' => $board->title,
            'data' => $listData
        ];
    }

    return view($data['url'], $data);
  }
}
