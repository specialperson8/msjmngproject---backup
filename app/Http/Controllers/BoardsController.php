<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BoardsController extends Controller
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

    // Get recently viewed boards (last 5 boards ordered by updated_at)
    $data['recently_viewed'] = Board::recentlyViewed($userId, 5)->get();

    // Get my boards (boards created by the current user)
    $data['my_boards'] = Board::active()
      ->where('user_create', $currentUsername) // Only boards created by this user
      ->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })
      ->orderBy('created_at', 'desc')
      ->get();

    // Get shared boards (boards where user has access but is not the creator)
    $data['shared_boards'] = Board::active()
      ->where('user_create', '!=', $currentUsername) // Exclude boards created by this user
      ->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })
      ->orderBy('created_at', 'desc')
      ->get();

    // Get available users for board creation
    $users = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
      ->where('isactive', '1') // Only active users
      ->where('username', '!=', $currentUsername) // Exclude current user
      ->orderBy('firstname', 'asc')
      ->get();    $data['available_users'] = $users->map(function ($userItem) {
      return [
        'id' => $userItem->id,
        'username' => $userItem->username,
        'name' => $userItem->firstname . ' ' . $userItem->lastname,
        'email' => $userItem->email,
        'image' => $userItem->image ? asset('storage/' . $userItem->image) : asset('assets/img/team-2.jpg'), // Default avatar if no image
      ];
    });

    return view($data['url'], $data);
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store($data)
  {
    // Handle AJAX request for creating a new board
    if (request()->ajax() && request()->has('title')) {
      return $this->createBoard(request());
    }

    // Handle AJAX request for creating a new list
    if (request()->ajax() && request()->has('list_title')) {
      return $this->createList(request());
    }
  }

  /**
   * Display the specified resource.
   */
  public function show($data)
  {
    $user = Auth::user();
    $userId = $user->id;

    // Check if this is an AJAX request for card data
    if (request()->ajax() && request()->has('card_id')) {
      return $this->getCard(request());
    }

    // Check if this is an AJAX request for creating a new list
    if (request()->ajax() && request()->has('list_title')) {
      return $this->createList(request());
    }

    // Get the board ID from the data array
    $id = $data['idencrypt'];

    // Find the board and ensure user has access
    $data['board'] = Board::active()
      ->with([
        'lists' => function ($query) {
          $query->where('isactive', '1')->orderBy('position', 'asc');
        },
        'lists.cards' => function ($query) {
          $query->where('isactive', '1')->orderBy('position', 'asc');
        }
      ])
      ->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })
      ->findOrFail($id);

    // Get lists separately if needed for additional processing
    $data['lists'] = $data['board']->lists;

    // Get cards grouped by list for easier template usage
    $data['cards_by_list'] = [];
    foreach ($data['lists'] as $list) {
      $data['cards_by_list'][$list->id] = $list->cards;
    }

    // Update the board's updated_at timestamp to track "recently viewed"
    $data['board']->touch();

    return view($data['url'], $data);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update($data)
  {
    // Handle AJAX request for moving cards
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_card') {
      return $this->moveCard(request(), $data);
    }

    // Handle AJAX request for updating list title
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_list_title') {
      return $this->updateListTitle(request(), $data);
    }
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }

  /**
   * Get card data for modal display
   */
  public function getCard(Request $request)
  {
    $user = Auth::user();
    $userId = $user->id;
    $cardId = $request->get('card_id');

    // Find the card and ensure user has access through board membership
    $card = Card::with([
      'list.board',
      'comments' => function ($query) {
        $query->orderBy('created_at', 'desc');
      },
      'attachments',
      'activities' => function ($query) {
        $query->orderBy('created_at', 'desc');
      }
    ])
      ->whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })
      ->findOrFail($cardId);

    // Determine priority based on due date (same logic as in show.blade.php)
    $priority = 'normal';
    $priorityColor = 'blue';
    $priorityText = 'NORMAL';

    if ($card->due_date) {
      $dueDate = \Carbon\Carbon::parse($card->due_date);
      $now = \Carbon\Carbon::now();
      $daysUntilDue = $now->diffInDays($dueDate, false);

      // If due date is within 7 days from now (or overdue), make it urgent/red
      if ($daysUntilDue <= 7) {
        $priority = 'urgent';
        $priorityColor = 'red';
        $priorityText = 'URGENT';
      }
    }

    return response()->json([
      'success' => true,
      'card' => [
        'id' => $card->id,
        'title' => $card->title,
        'description' => $card->description,
        'user_create' => $card->user_create,
        'due_date' => $card->due_date ? $card->due_date->format('Y-m-d') : null,
        'created_at' => $card->created_at->format('Y-m-d'),
        'comments' => $card->comments,
        'attachments' => $card->attachments,
        'activities' => $card->activities,
        'list_title' => $card->list->title,
        'board_title' => $card->list->board->title,
        'priority' => $priority,
        'priority_color' => $priorityColor,
        'priority_text' => $priorityText,
        'days_until_due' => $card->due_date ? $daysUntilDue : null
      ]
    ]);
  }

  /**
   * Create a new list for the board
   */
  public function createList(Request $request)
  {
    $user = Auth::user();
    $userId = $user->id;
    $boardId = $request->get('board_id');
    $listTitle = $request->get('list_title');

    // Validate input
    $request->validate([
      'list_title' => 'required|string|max:255',
      'board_id' => 'required|integer|exists:boards,id'
    ]);

    // Check if user has access to this board
    $board = Board::whereHas('users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($boardId);

    // Get the next position for this board
    $nextPosition = BoardList::where('board_id', $boardId)
      ->where('isactive', '1')
      ->max('position') + 1;

    // Create the new list
    $list = BoardList::create([
      'board_id' => $boardId,
      'title' => $listTitle,
      'position' => $nextPosition,
      'isactive' => '1',
      'user_create' => $user->username,
      'user_update' => $user->username
    ]);

    return response()->json([
      'success' => true,
      'message' => 'List created successfully',
      'list' => [
        'id' => $list->id,
        'title' => $list->title,
        'position' => $list->position
      ]
    ]);
  }

  /**
   * Create a new board
   */
  public function createBoard(Request $request)
  {
    // Get current user using session (consistent with other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;

    // Validate input
    $request->validate([
      'title' => 'required|string|max:150',
      'background' => 'required|string',
      'member_ids' => 'nullable|string'
    ]);

    try {
      // Create the new board
      $board = Board::create([
        'title' => $request->get('title'),
        'image_path' => $request->get('background'), // Store the background class
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername
      ]);

      // Add the creator as admin
      $board->users()->attach($userId, [
        'role_in_board' => 'admin',
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername
      ]);

      // Add selected members if any
      $memberIds = $request->get('member_ids');
      if (!empty($memberIds)) {
        $memberIdArray = explode(',', $memberIds);
        $memberIdArray = array_filter($memberIdArray); // Remove empty values

        foreach ($memberIdArray as $memberId) {
          $memberId = (int) trim($memberId);

          // Verify the user exists and is active
          $memberUser = User::where('id', $memberId)->where('isactive', '1')->first();
          if ($memberUser) {
            $board->users()->attach($memberId, [
              'role_in_board' => 'member',
              'isactive' => '1',
              'user_create' => $currentUsername,
              'user_update' => $currentUsername
            ]);
          }
        }
      }

      return response()->json([
        'success' => true,
        'message' => 'Board created successfully',
        'board' => [
          'id' => $board->id,
          'title' => $board->title,
          'background' => $board->image_path
        ]
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error creating board: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update list title
   */
  public function updateListTitle(Request $request, $data)
  {
    $user = Auth::user();
    $userId = $user->id;
    $listId = $request->get('list_id'); // Get list ID from request body
    $newTitle = $request->get('title');

    // Validate input
    $request->validate([
      'list_id' => 'required|integer|exists:lists,id',
      'title' => 'required|string|max:150'
    ]);

    // Find the list and ensure user has access
    $list = BoardList::whereHas('board.users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($listId);

    // Update the list title
    $list->update([
      'title' => $newTitle,
      'user_update' => $user->username
    ]);

    return response()->json([
      'success' => true,
      'message' => 'List title updated successfully',
      'list' => [
        'id' => $list->id,
        'title' => $list->title
      ]
    ]);
  }

  /**
   * Move a card to a different list or position
   */
  public function moveCard(Request $request, $data)
  {
    $user = Auth::user();
    $userId = $user->id;
    $cardId = $request->get('card_id'); // Get card ID from request body
    $newListId = $request->get('list_id');
    $newPosition = $request->get('position');

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'list_id' => 'required|integer|exists:lists,id',
      'position' => 'required|integer|min:0'
    ]);

    // Find the card and ensure user has access
    $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($cardId);

    // Verify the target list exists and user has access to it
    $targetList = BoardList::whereHas('board.users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($newListId);

    $oldListId = $card->list_id;

    // Update the card's list and position
    $card->update([
      'list_id' => $newListId,
      'position' => $newPosition,
      'user_update' => $user->username
    ]);

    // Reorder other cards in both old and new lists
    $this->reorderCards($oldListId);
    if ($oldListId !== $newListId) {
      $this->reorderCards($newListId);
    }

    return response()->json([
      'success' => true,
      'message' => 'Card moved successfully',
      'card' => [
        'id' => $card->id,
        'old_list_id' => $oldListId,
        'new_list_id' => $newListId,
        'new_position' => $newPosition
      ]
    ]);
  }

  /**
   * Reorder cards in a list to maintain sequential positions
   */
  private function reorderCards($listId)
  {
    $cards = Card::where('list_id', $listId)
      ->where('isactive', '1')
      ->orderBy('position', 'asc')
      ->get();

    foreach ($cards as $index => $card) {
      $card->update(['position' => $index + 1]);
    }
  }

  /**
   * Fetch available users for member selection
   */
  public function getUsers($data)
  {
    $users = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
      ->where('username', '!=', auth()->user()->username) // Exclude current user
      ->orderBy('firstname', 'asc')
      ->get();

    $formattedUsers = $users->map(function ($user) {
      return [
        'id' => $user->id,
        'username' => $user->username,
        'name' => $user->firstname . ' ' . $user->lastname,
        'email' => $user->email,
        'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg'), // Default avatar if no image
      ];
    });

    return response()->json([
      'success' => true,
      'users' => $formattedUsers
    ]);
  }
}
