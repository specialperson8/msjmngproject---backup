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
    $userId = $user->id;

    // Get dashboard statistics
    // First check if user has any board access through board_user table
    $hasUserBoardAccess = DB::table('board_user')
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->exists();

    if ($hasUserBoardAccess) {
        // Count boards that user has access to via board_user table
        $data['total_boards'] = Board::where('boards.isactive', '1')
            ->whereHas('users', function ($q) use ($userId) {
                $q->where('users.id', $userId)->where('board_user.isactive', '1');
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
        $data['total_cards'] = Card::whereHas('board', function($query) use ($userId) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($userId) {
                          $q->where('users.id', $userId)->where('board_user.isactive', '1');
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
        $data['overdue_cards'] = Card::whereHas('board', function($query) use ($userId) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($userId) {
                          $q->where('users.id', $userId)->where('board_user.isactive', '1');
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
            ->whereHas('board', function($query) use ($userId) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($userId) {
                          $q->where('users.id', $userId)->where('board_user.isactive', '1');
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

    // Get recent activities - only show activities where current user is the recipient
    $data['recent_activities'] = Activity::with(['user', 'actor', 'card', 'board'])
        ->where('activities.user_id', $user->id) // Only show activities for this user
        ->where('activities.isactive', '1')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    // Get user's cards (only from active lists)
    if ($hasUserBoardAccess) {
        $data['user_cards'] = Card::with(['board', 'list', 'activeUsers'])
            ->whereHas('board', function($query) use ($userId) {
                $query->where('boards.isactive', '1')
                      ->whereHas('users', function ($q) use ($userId) {
                          $q->where('users.id', $userId)->where('board_user.isactive', '1');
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
    // 1) Boards yang dibuat oleh user saat ini
    $ownedBoards = Board::query()
        ->where('boards.isactive', '1')
        ->where('boards.user_create', $currentUsername)
        ->select('boards.id', 'boards.title');

    // 2) Boards dimana user adalah ADMIN di pivot board_user
    $adminBoards = Board::query()
        ->join('board_user as bu', 'bu.board_id', '=', 'boards.id')
        ->where('boards.isactive', '1')
        ->where('bu.isactive', '1')
        ->where('bu.user_id', $userId) // pakai username sesuai database kamu
        ->whereRaw("LOWER(TRIM(bu.role_in_board)) = 'admin'")
        ->select('boards.id', 'boards.title');

    // Gabungkan keduanya (unique by id) untuk dropdown
    $allBoards = $ownedBoards->get()
        ->merge($adminBoards->get())
        ->unique('id')
        ->sortBy('title')
        ->values();

    // Sumber dropdown
    $data['all_boards'] = $allBoards;

    // Ambil detail boards untuk chart (lists + cards)
    $boards = Board::whereIn('id', $allBoards->pluck('id'))
        ->with([
            'lists' => function ($query) {
                $query->where('lists.isactive', '1')->orderBy('position');
            },
            'lists.cards' => function ($query) {
                $query->where('cards.isactive', '1');
            }
        ])
        ->get();

    // Generate chart data (only include active lists and active cards)
    $data['chart_data'] = [];
    foreach ($boards as $board) {
        $listData = [];
        foreach ($board->lists as $list) {
            // Only count if list is active
            if ($list->isactive == '1') {
                $listData[$list->title] = (int) $list->cards->count(); // 0 jika kosong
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
