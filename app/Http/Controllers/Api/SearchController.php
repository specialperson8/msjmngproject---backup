<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\Card;
use App\Models\BoardList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
  /**
   * Perform global search across boards, cards, and lists
   */
  public function search(Request $request)
  {
    $query = $request->get('q');

    if (empty($query) || strlen($query) < 2) {
      return response()->json([
        'boards' => [],
        'cards' => [],
        'lists' => [],
        'total_results' => 0,
        'not_found' => false
      ]);
    }

    // Get user from session - try multiple session keys
    $username = session('username') ?: session('user') ?: null;

    if (!$username) {
      return response()->json([
        'boards' => [],
        'cards' => [],
        'lists' => [],
        'total_results' => 0,
        'not_found' => true,
        'error' => 'Authentication required'
      ]);
    }

    try {
      $user = \App\Models\User::find($username);

      if (!$user) {
        return response()->json([
          'boards' => [],
          'cards' => [],
          'lists' => [],
          'total_results' => 0,
          'not_found' => true,
          'error' => 'User not found'
        ]);
      }

      // Search boards where user is a member using direct DB query
      $boards = DB::table('boards')
        ->join('board_user', 'boards.id', '=', 'board_user.board_id')
        ->where('board_user.user_id', $user->id)
        ->where('board_user.isactive', '1')
        ->where('boards.title', 'LIKE', "%{$query}%")
        ->where('boards.isactive', '1')
        ->select('boards.id', 'boards.title')
        ->limit(5)
        ->get()
        ->map(function ($board) {
          return [
            'id' => $board->id,
            'title' => $board->title,
            'description' => 'Board'
          ];
        });

      // Search cards where user has access through boards (including search by creator and custom fields)
      $cards = DB::table('cards')
        ->join('lists', 'cards.list_id', '=', 'lists.id')
        ->join('boards', 'lists.board_id', '=', 'boards.id')
        ->join('board_user', 'boards.id', '=', 'board_user.board_id')
        ->leftJoin('users', 'cards.user_create', '=', 'users.username')
        ->leftJoin('custom_fields', function($join) {
          $join->on('cards.id', '=', 'custom_fields.card_id')
               ->where('custom_fields.isactive', '1');
        })
        ->where('board_user.user_id', $user->id)
        ->where('board_user.isactive', '1')
        ->where(function ($q) use ($query) {
          $q->where('cards.title', 'LIKE', "%{$query}%")
            ->orWhere('cards.description', 'LIKE', "%{$query}%")
            ->orWhere('users.username', 'LIKE', "%{$query}%")
            ->orWhere('users.firstname', 'LIKE', "%{$query}%")
            ->orWhere('users.lastname', 'LIKE', "%{$query}%")
            ->orWhere(DB::raw("CONCAT(users.firstname, ' ', users.lastname)"), 'LIKE', "%{$query}%")
            ->orWhere('custom_fields.name', 'LIKE', "%{$query}%")
            ->orWhere('custom_fields.value', 'LIKE', "%{$query}%");
        })
        ->where('cards.isactive', '1')
        ->where('boards.isactive', '1')
        ->select(
          'cards.id',
          'cards.title',
          'cards.description',
          'cards.user_create',
          DB::raw("CONCAT(COALESCE(users.firstname, ''), ' ', COALESCE(users.lastname, '')) as user_fullname"),
          'boards.id as board_id',
          'boards.title as board_title',
          'lists.title as list_title',
          DB::raw("GROUP_CONCAT(DISTINCT CONCAT(custom_fields.name, ': ', custom_fields.value) SEPARATOR ' | ') as custom_fields_matched")
        )
        ->groupBy('cards.id', 'cards.title', 'cards.description', 'cards.user_create', 'boards.id', 'boards.title', 'lists.title', 'users.firstname', 'users.lastname')
        ->limit(5)
        ->get()
        ->map(function ($card) use ($query) {
          // Filter custom fields to only show those matching the query
          $matchedFields = [];
          if ($card->custom_fields_matched) {
            $fields = explode(' | ', $card->custom_fields_matched);
            foreach ($fields as $field) {
              if (stripos($field, $query) !== false && $field !== ': ') {
                $matchedFields[] = $field;
              }
            }
          }
          
          return [
            'id' => $card->id,
            'title' => $card->title,
            'board_id' => $card->board_id,
            'board_title' => $card->board_title,
            'list_title' => $card->list_title,
            'description' => $card->description,
            'user_create' => trim($card->user_fullname) ?: $card->user_create,
            'custom_fields' => $matchedFields
          ];
        });

      // Search lists where user has access through boards
      $lists = DB::table('lists')
        ->join('boards', 'lists.board_id', '=', 'boards.id')
        ->join('board_user', 'boards.id', '=', 'board_user.board_id')
        ->where('board_user.user_id', $user->id)
        ->where('board_user.isactive', '1')
        ->where('lists.title', 'LIKE', "%{$query}%")
        ->where('lists.isactive', '1')
        ->where('boards.isactive', '1')
        ->select(
          'lists.id',
          'lists.title',
          'boards.id as board_id',
          'boards.title as board_title'
        )
        ->limit(5)
        ->get()
        ->map(function ($list) {
          return [
            'id' => $list->id,
            'title' => $list->title,
            'board_id' => $list->board_id,
            'board_title' => $list->board_title,
            'description' => 'List in ' . $list->board_title
          ];
        });

      $totalResults = $boards->count() + $cards->count() + $lists->count();

      return response()->json([
        'boards' => $boards,
        'cards' => $cards,
        'lists' => $lists,
        'total_results' => $totalResults,
        'not_found' => $totalResults === 0
      ]);

    } catch (\Exception $e) {
      \Log::error('Search error: ' . $e->getMessage());

      return response()->json([
        'boards' => [],
        'cards' => [],
        'lists' => [],
        'total_results' => 0,
        'not_found' => false,
        'error' => 'Search temporarily unavailable'
      ], 500);
    }
  }

  /**
   * Quick search for autocomplete suggestions
   */
  public function suggestions(Request $request)
  {
    $query = $request->get('q');

    if (empty($query) || strlen($query) < 1) {
      return response()->json([]);
    }

    $username = session('username');
    if (!$username) {
      return response()->json([]);
    }

    $user = \App\Models\User::find($username);
    if (!$user) {
      return response()->json([]);
    }

    try {
      $suggestions = [];

      // Get suggestions from boards
      $boards = DB::table('boards')
        ->join('board_user', 'boards.id', '=', 'board_user.board_id')
        ->where('board_user.user_id', $user->id)
        ->where('board_user.isactive', '1')
        ->where('boards.title', 'LIKE', "%{$query}%")
        ->where('boards.isactive', '1')
        ->select('boards.title')
        ->limit(2)
        ->pluck('title');

      // Get suggestions from cards
      $cards = DB::table('cards')
        ->join('lists', 'cards.list_id', '=', 'lists.id')
        ->join('boards', 'lists.board_id', '=', 'boards.id')
        ->join('board_user', 'boards.id', '=', 'board_user.board_id')
        ->leftJoin('users', 'cards.user_create', '=', 'users.username')
        ->where('board_user.user_id', $user->id)
        ->where('board_user.isactive', '1')
        ->where(function ($q) use ($query) {
          $q->where('cards.title', 'LIKE', "%{$query}%")
            ->orWhere('users.username', 'LIKE', "%{$query}%")
            ->orWhere('users.firstname', 'LIKE', "%{$query}%")
            ->orWhere('users.lastname', 'LIKE', "%{$query}%");
        })
        ->where('cards.isactive', '1')
        ->where('boards.isactive', '1')
        ->select('cards.title')
        ->limit(2)
        ->pluck('title');

      // Get suggestions from lists
      $lists = DB::table('lists')
        ->join('boards', 'lists.board_id', '=', 'boards.id')
        ->join('board_user', 'boards.id', '=', 'board_user.board_id')
        ->where('board_user.user_id', $user->id)
        ->where('board_user.isactive', '1')
        ->where('lists.title', 'LIKE', "%{$query}%")
        ->where('lists.isactive', '1')
        ->where('boards.isactive', '1')
        ->select('lists.title')
        ->limit(2)
        ->pluck('title');

      $suggestions = $boards->concat($cards)->concat($lists)->unique()->take(6)->values();

      return response()->json($suggestions);

    } catch (\Exception $e) {
      \Log::error('Suggestions error: ' . $e->getMessage());
      return response()->json([]);
    }
  }
}
