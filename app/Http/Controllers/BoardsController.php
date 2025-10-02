<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Support\Facades\DB;
use App\Models\Activity;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
      ->get();
    $data['available_users'] = $users->map(function ($userItem) {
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
    // Handle AJAX request for creating a new card
    if (request()->ajax() && request()->has('card_title')) {
      return $this->createCard(request());
    }

    // Handle AJAX request for creating a new board
    if (request()->ajax() && request()->has('title')) {
      return $this->createBoard(request());
    }

    // Handle AJAX request for creating a new list
    if (request()->ajax() && request()->has('list_title')) {
      return $this->createList(request());
    }

    // Handle AJAX request for creating a new comment
    if (request()->ajax() && request()->has('comment_content')) {
      return $this->createComment(request());
    }

    // Handle AJAX request for creating a new comment
    if (request()->ajax() && request()->has('comment_content')) {
      return $this->createComment(request());
    }
  }

  /**
   * Display the specified resource.
   */
  public function show($data)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;

    // AJAX: Get card data
    if (request()->ajax() && request()->has('card_id')) {
      return $this->getCard(request());
    }

    // AJAX: Create new list
    if (request()->ajax() && request()->has('list_title')) {
      return $this->createList(request());
    }

    // Get the board ID from the data array
    $id = $data['idencrypt'];

    // Get current user ID
    $data['current_user_id'] = $userId;

    // Check if current user is admin of this board
    $currentUserBoardRole = DB::table('board_user')
      ->where('board_id', $id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    $isAdmin = $currentUserBoardRole && strtolower($currentUserBoardRole) === 'admin';

    // Find the board and ensure user has access
    $data['board'] = Board::active()
      ->with([
        'lists' => function ($query) {
          $query->where('isactive', '1')->orderBy('position', 'asc');
        },
        'lists.cards' => function ($query) use ($userId, $isAdmin) {
          $query->where('isactive', '1')
            ->orderBy('position', 'asc');

          // Only filter by card membership if user is NOT an admin
          if (!$isAdmin) {
            $query->whereHas('users', function ($q) use ($userId) {
              $q->where('user_id', $userId)
                ->where('card_user.isactive', '1');
            });
          }

          $query->withCount([
            'comments' => function ($q) {
              $q->where('isactive', '1');
            },
            'attachments' => function ($q) {
              $q->where('isactive', '1');
            }
          ]);
        },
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

    // Get available users for board creation
    $users = DB::table('users')
      ->select('id', 'username', 'firstname', 'lastname', 'email', 'image')
      ->where('isactive', '1') // Only active users
      ->where('username', '!=', $currentUsername) // Exclude current user
      ->orderBy('firstname', 'asc')
      ->get();
    $data['all_available_users'] = $users->map(function ($userItem) {
      return [
        'id' => $userItem->id,
        'username' => $userItem->username,
        'name' => $userItem->firstname . ' ' . $userItem->lastname,
        'email' => $userItem->email,
        'image' => $userItem->image ? asset('storage/' . $userItem->image) : asset('assets/img/team-2.jpg'), // Default avatar if no image
      ];
    });

    $data['available_users'] = $users->map(function ($userItem) {
      return [
        'id' => $userItem->id,
        'username' => $userItem->username,
        'name' => $userItem->firstname . ' ' . $userItem->lastname,
        'email' => $userItem->email,
        'image' => $userItem->image ? asset('storage/' . $userItem->image) : asset('assets/img/team-2.jpg'), // Default avatar if no image
      ];
    });

    $boardMembers = DB::table('users')
      ->select(
        'users.id',
        'users.username',
        'users.firstname',
        'users.lastname',
        'users.email',
        'users.image',
        'board_user.role_in_board as role'
      )
      ->join('board_user', 'users.id', '=', 'board_user.user_id')
      ->where('board_user.board_id', $id)
      ->where('board_user.isactive', '1')
      ->orderBy('users.firstname', 'asc')
      ->get();

    $data['board_users'] = $boardMembers->map(function ($userItem) {
      return [
        'id' => $userItem->id,
        'username' => $userItem->username,
        'name' => $userItem->firstname . ' ' . $userItem->lastname,
        'email' => $userItem->email,
        'image' => $userItem->image ? asset('storage/' . $userItem->image) : asset('assets/img/team-2.jpg'),
        'role' => $userItem->role,
      ];
    });

    $board = $data['board'];

    $data['board_owner'] = $board->user_create;

    $currentUserBoardPivot = DB::table('board_user')
      ->where('board_id', $data['board']->id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->first();
    $data['current_user_role'] = $currentUserBoardPivot ? strtolower($currentUserBoardPivot->role_in_board) : null;

    // Filter archived cards to only show cards the user is a member of
    $data['archived_cards'] = $board->cards()
      ->where('cards.isactive', '0')
      ->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('card_user.isactive', '1');
      })
      ->get();

    $data['archived_lists'] = $board->lists()->where('lists.isactive', '0')->get();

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
    // AJAX: Move card
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_card') {
      return $this->moveCard(request(), $data);
    }

    // AJAX: Move list
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_list') {
      return $this->moveList(request(), $data);
    }

    // AJAX: Update board title
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_board_title') {
      return $this->updateBoardTitle(request(), $data);
    }

    // AJAX: Update list title
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_list_title') {
      return $this->updateListTitle(request(), $data);
    }

    // AJAX: Update card details
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_card') {
      return $this->updateCard(request(), $data);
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
   * Archive a board
   */
  public function archive($data)
  {
    try {
      // Get current user using session (same pattern as other methods)
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Get board ID from the data array
      $boardId = $data['idencrypt'];

      // Find the board and ensure user has access and is admin
      $board = Board::whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1')
          ->where('board_user.role_in_board', 'admin'); // Only admin can archive
      })->findOrFail($boardId);

      // Set board as inactive (archived)
      $board->update([
        'isactive' => '0',
        'user_update' => $currentUsername,
      ]);

      // Create notification for board archive
      Log::info("About to create archive notification for user: $userId, board: " . $board->title);
      $archiveNotificationResult = NotificationsController::createNotification(
        $userId,
        'board_archived',
        'You archived board "' . $board->title . '"',
        $board->id
      );
      Log::info('Archive notification result: ' . ($archiveNotificationResult ? "Success (ID: {$archiveNotificationResult->id})" : 'Failed'));

      // Note: We don't deactivate user-board relationships
      // so users can still access archived boards in Archives section

      return response()->json([
        'success' => true,
        'message' => 'Board archived successfully',
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error archiving board: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Get card data for modal display
   */
  public function getCard(Request $request)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $cardId = $request->get('card_id');

    // Find the card and ensure user has access through board membership
    $card = Card::with([
      'list.board',
      'users' => function ($query) {
        $query->wherePivot('isactive', '1');
      },
      'comments' => function ($query) {
        $query->with('user')
          ->where('isactive', '1')
          ->orderBy('created_at', 'desc');
      },
      'attachments',
      'activities' => function ($query) {
        $query->with('user')
          ->where('isactive', '1')
          ->orderBy('created_at', 'desc');
      },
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

    // Get current user's role in the board
    $userRole = DB::table('board_user')
      ->where('board_id', $card->list->board_id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    // Check if current user is the card creator
    $cardCreatorUser = User::where('username', $card->user_create)->first();
    $cardCreatorUserId = $cardCreatorUser ? $cardCreatorUser->id : null;
    $isCardCreator = ($userId == $cardCreatorUserId);
    $isAdmin = strtolower($userRole) === 'admin';

    // Determine if user can edit card (admin or card creator)
    $canEdit = $isAdmin || $isCardCreator;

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
        'user_create_id' => $cardCreatorUserId,
        'can_edit' => $canEdit,
        'is_admin' => $isAdmin,
        'is_creator' => $isCardCreator,
        'due_date' => $card->due_date ? $card->due_date->format('Y-m-d') : null,
        'created_at' => $card->created_at->format('Y-m-d'),
        'comments' => $card->comments
          ->where('isactive', '1')
          ->map(function ($comment) {
            return [
              'id' => $comment->id,
              'content' => NotificationsController::formatMentionsInContent($comment->content),
              'raw_content' => $comment->content,
              'created_at' => $comment->created_at,
              'user_create' => $comment->user_create,
              'user' => $comment->user ? [
                'id' => $comment->user->id,
                'name' => trim($comment->user->firstname . ' ' . $comment->user->lastname),
                'email' => $comment->user->email,
                'image' => $comment->user->image ? asset('storage/' . $comment->user->image) : asset('assets/img/team-2.jpg')
              ] : null
            ];
          }),
        'attachments' => $card->attachments
          ->where('isactive', '1')
          ->map(function ($att) {
            return [
              'id' => $att->id,
              'path' => $att->type === 'link'
                ? $att->file_path
                : asset('storage/' . $att->file_path),
              'name' => $att->filename,
              'type' => $att->type,
              'displayText' => $att->filename,
              'created_at' => $att->created_at->format('Y-m-d H:i'),
            ];
          }),
        'activities' => $card->activities
          ->where('isactive', '1')
          ->map(function ($activity) {
            // Parse data if it's a JSON string
            $data = $activity->data ?? '{}';
            if (is_string($data)) {
              $data = json_decode($data, true) ?? [];
            }

            return [
              'id' => $activity->id,
              'action' => $activity->action,
              'description' => $activity->description,
              'data' => $data,
              'created_at' => $activity->created_at,
              'user_create' => $activity->user_create,
              'user' => $activity->user ? [
                'id' => $activity->user->id,
                'name' => trim($activity->user->firstname . ' ' . $activity->user->lastname),
                'email' => $activity->user->email,
                'image' => $activity->user->image ? asset('storage/' . $activity->user->image) : asset('assets/img/team-2.jpg')
              ] : null
            ];
          }),
        'members' => $card->users->map(function ($user) {
          return [
            'id' => $user->id,
            'name' => trim($user->firstname . ' ' . $user->lastname),
            'email' => $user->email,
            'image' => $user->image ? asset('storage/' . $user->image) : asset('storage/noimage.png')
          ];
        }),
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
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $boardId = $request->get('board_id');
    $listTitle = $request->get('list_title');

    // Check if user is admin of this board
    $userRole = DB::table('board_user')
      ->where('board_id', $boardId)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    // Only admins can create lists
    if (!$userRole || strtolower($userRole) !== 'admin') {
      return response()->json([
        'success' => false,
        'message' => 'Only board admins can create lists'
      ], 403);
    }

    // Validate input
    $request->validate([
      'list_title' => 'required|string|max:255',
      'board_id' => 'required|integer|exists:boards,id',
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
      'user_create' => $currentUsername,
      'user_update' => $currentUsername,
    ]);

    // Create notification for list creation
    NotificationsController::createNotification(
      $userId,
      'list_created',
      'You created list "' . $list->title . '"',
      $boardId
    );

    // Notify other board members about new list
    $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
      $query->where('board_id', $boardId)
        ->where('board_user.isactive', '1');
    })->where('id', '!=', $userId)->get();

    foreach ($boardMembers as $member) {
      NotificationsController::createNotification(
        $member->id,
        'list_created',
        $user->firstname . ' ' . $user->lastname . ' created list "' . $list->title . '"',
        $boardId
      );
    }

    return response()->json([
      'success' => true,
      'message' => 'List created successfully',
      'list' => [
        'id' => $list->id,
        'title' => $list->title,
        'position' => $list->position,
      ],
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
    try {
      $request->validate([
        'title' => 'required|string|max:150',
        'background' => 'required|string',
        'member_ids' => 'nullable|string',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    try {
      // Create the new board
      $board = Board::create([
        'title' => $request->get('title'),
        'image_path' => $request->get('background'), // Store the background class
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Add the creator as admin
      $board->users()->attach($userId, [
        'role_in_board' => 'admin',
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Add selected members if any
      $memberIds = $request->get('member_ids');
      if (! empty($memberIds)) {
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
              'user_update' => $currentUsername,
            ]);

            // Create notification for added user
            NotificationsController::createNotification(
              $memberId,
              'user_added',
              $user->firstname . ' ' . $user->lastname . ' added you to board "' . $board->title . '"',
              $board->id
            );
          }
        }
      }

      // Create notification for board creation
      Log::info("About to create board notification for user: $userId, board: " . $board->title);
      $notificationResult = NotificationsController::createNotification(
        $userId,
        'board_created',
        'You created board "' . $board->title . '"',
        $board->id
      );
      Log::info('Board notification result: ' . ($notificationResult ? "Success (ID: {$notificationResult->id})" : 'Failed'));

      return response()->json([
        'success' => true,
        'message' => 'Board created successfully',
        'board' => [
          'id' => $board->id,
          'title' => $board->title,
          'background' => $board->image_path,
        ],
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error creating board: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Create a new card
   */
  public function createCard(Request $request)
  {
    // Get current user using session (consistent with other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;

    // Validate input
    try {
      $request->validate([
        'list_id' => 'required|integer|exists:lists,id',
        'title' => 'required|string|max:150',
        'description' => [
          'required',
          function ($attribute, $value, $fail) {
            if (empty(trim(strip_tags($value)))) {
              $fail('The description field is required.');
            }
          }
        ],
        'due_date' => 'required|date',
        'member_ids' => 'nullable|string',
        'attachments.*' => 'file|max:10240',
        'attachment_links.*' => 'nullable|max:500',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    try {
      $listId = $request->get('list_id');

      // Verify user has access to this board through the list
      $list = BoardList::whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($listId);

      // Get the next position for this list
      $nextPosition = Card::where('list_id', $listId)
        ->where('isactive', '1')
        ->max('position') + 1;

      // Create the new card
      $card = Card::create([
        'list_id' => $listId,
        'title' => $request->get('title'),
        'description' => $request->get('description'),
        'due_date' => $request->get('due_date'),
        'position' => $nextPosition,
        'user_id' => $userId,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Handle file attachments (if any)
      if ($request->hasFile('attachments')) {
        foreach ($request->file('attachments') as $uploadedFile) {
          $path = $uploadedFile->store('attachments', 'public');
          $card->attachments()->create([
            'filename' => $uploadedFile->getClientOriginalName(),
            'file_path' => $path,
            'type' => $uploadedFile->getMimeType(),
            'isactive' => '1',
            'user_create' => $currentUsername,
            'user_update' => $currentUsername,
          ]);
        }
      }

      // Handle attachment links (if any)
      if ($request->has('attachment_links')) {
        foreach ($request->input('attachment_links') as $linkJson) {
          $linkObj = json_decode($linkJson, true);
          $link = $linkObj['link'] ?? '';
          $displayText = $linkObj['displayText'] ?? $link;
          if (filter_var($link, FILTER_VALIDATE_URL)) {
            $card->attachments()->create([
              'filename' => $displayText,
              'file_path' => $link,
              'type' => 'link',
              'isactive' => '1',
              'user_create' => $currentUsername,
              'user_update' => $currentUsername,
            ]);
          }
        }
      }

      // Handle selected members (if any)
      $memberIds = $request->get('member_ids');
      $memberIdArray = [];

      if (!empty($memberIds)) {
        $memberIdArray = explode(',', $memberIds);
        $memberIdArray = array_filter($memberIdArray); // Remove empty values
      }

      // Always add creator's user ID
      if (!in_array($userId, $memberIdArray)) {
        $memberIdArray[] = $userId;
      }

      foreach ($memberIdArray as $memberId) {
        $memberId = (int) trim($memberId);

        // Verify the user exists, is active, and is a member of this board
        $memberUser = User::where('id', $memberId)
          ->where('isactive', '1')
          ->whereHas('boards', function ($query) use ($list) {
            $query->where('board_id', $list->board_id)
              ->where('board_user.isactive', '1');
          })
          ->first();

        if ($memberUser) {
          $card->users()->attach($memberId, [
            'isactive' => '1',
            'user_create' => $currentUsername,
            'user_update' => $currentUsername,
          ]);

          // Create member_added activity only if the member is not the card creator
          if ($memberId != $userId) {
            // Create notification for the added member - this will also create the activity
            NotificationsController::createNotification(
              $memberId,
              'member_added',
              $memberUser->firstname . ' ' . $memberUser->lastname . ' has been added as a member on this card',
              $list->board_id,
              $card->id,
              [
                'member_id' => $memberId,
                'member_name' => $memberUser->firstname . ' ' . $memberUser->lastname,
                'added_by' => $currentUsername
              ]
            );
          }
        }
      }

      // Create notification for card creation
      $cardNotificationResult = NotificationsController::createNotification(
        $userId,
        'card_created',
        'You created card "' . $card->title . '"',
        $list->board_id,
        $card->id
      );

      // Note: Removed notification to other board members to avoid confusion
      // Only the card creator should receive the card_created notification

      // Determine card border color based on due date
      $borderColor = 'blue';
      if ($card->due_date) {
        $dueDate = \Carbon\Carbon::parse($card->due_date);
        $now = \Carbon\Carbon::now();
        $daysUntilDue = $now->diffInDays($dueDate, false);

        // If due date is within 7 days from now (or overdue), make it red
        if ($daysUntilDue <= 7) {
          $borderColor = 'red';
        }
      }

      // Note: Removed createCardActivity call to avoid duplication since NotificationsController already logs to activities table

      return response()->json([
        'success' => true,
        'message' => 'Card created successfully',
        'card' => [
          'id' => $card->id,
          'list_id' => $card->list_id,
          'title' => $card->title,
          'created_at' => $card->created_at->format('Y-m-d'),
          'user_create' => $currentUsername,
          'border_color' => $borderColor,
          'due_date' => $card->due_date,
          'due_date_formatted' => $card->due_date ? \Carbon\Carbon::parse($card->due_date)->format('d M y') : null,
          'comments_count' => $card->comments()->where('isactive', '1')->count(),
          'attachments_count' => $card->attachments()->where('isactive', '1')->count(),
        ]
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error creating card: ' . $e->getMessage(),
      ], 500);
    }
  }


  /**
   * Update board title
   */
  public function updateBoardTitle(Request $request, $data)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $boardId = $request->get('board_id'); // Get board ID from request body
    $newTitle = $request->get('title');

    // Validate input
    $request->validate([
      'board_id' => 'required|integer|exists:boards,id',
      'title' => 'required|string|max:150',
    ]);

    // Find the board and ensure user has access
    $board = Board::whereHas('users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($boardId);

    // Check if user is admin of this board
    $userRole = DB::table('board_user')
      ->where('board_id', $boardId)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    // Only admins can update board title
    if (!$userRole || strtolower($userRole) !== 'admin') {
      return response()->json([
        'success' => false,
        'message' => 'Only board admins can edit board title'
      ], 403);
    }

    // Update the board title
    $board->update([
      'title' => $newTitle,
      'user_update' => $currentUsername,
    ]);

    return response()->json([
      'success' => true,
      'message' => 'Board title updated successfully',
      'board' => [
        'id' => $board->id,
        'title' => $board->title,
      ],
    ]);
  }

  /**
   * Update list title
   */
  public function updateListTitle(Request $request, $data)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $listId = $request->get('list_id'); // Get list ID from request body
    $newTitle = $request->get('title');

    // Validate input
    $request->validate([
      'list_id' => 'required|integer|exists:lists,id',
      'title' => 'required|string|max:150',
    ]);

    // Find the list and ensure user has access
    $list = BoardList::whereHas('board.users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($listId);

    // Check if user is admin of this board
    $userRole = DB::table('board_user')
      ->where('board_id', $list->board_id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    // Only admins can update list titles
    if (!$userRole || strtolower($userRole) !== 'admin') {
      return response()->json([
        'success' => false,
        'message' => 'Only board admins can edit list titles'
      ], 403);
    }

    // Update the list title
    $list->update([
      'title' => $newTitle,
      'user_update' => $currentUsername,
    ]);

    return response()->json([
      'success' => true,
      'message' => 'List title updated successfully',
      'list' => [
        'id' => $list->id,
        'title' => $list->title,
      ],
    ]);
  }

  /**
   * Update card details
   */
  public function updateCard(Request $request, $data)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $cardId = $request->get('card_id');
    $field = $request->get('field');
    $value = $request->get('value');

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'field' => 'required|string|in:title,description,due_date,members,attachments',
      'value' => 'nullable',
    ]);

    try {
      // Find the card and ensure user has access
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($cardId);

      // Update based on field type
      switch ($field) {
        case 'title':
          $request->validate(['value' => 'required|string|max:150']);
          $card->update([
            'title' => $value,
            'user_update' => $currentUsername,
          ]);
          break;

        case 'description':
          $card->update([
            'description' => $value,
            'user_update' => $currentUsername,
          ]);
          break;

        case 'due_date':
          $card->update([
            'due_date' => $value ? $value : null,
            'user_update' => $currentUsername,
          ]);
          break;

        case 'members':
          // Handle member assignment
          // Get current members before detaching
          $currentMembers = $card->users()->pluck('users.id')->toArray();

          $card->users()->detach(); // Remove all existing members

          if (! empty($value)) {
            $memberIdArray = explode(',', $value);
            $memberIdArray = array_filter($memberIdArray); // Remove empty values
            $newMemberIds = [];

            foreach ($memberIdArray as $memberId) {
              $memberId = (int) trim($memberId);

              // Verify the user exists, is active, and is a member of this board
              $memberUser = User::where('id', $memberId)
                ->where('isactive', '1')
                ->whereHas('boards', function ($query) use ($card) {
                  $query->where('board_id', $card->list->board_id)
                    ->where('board_user.isactive', '1');
                })
                ->first();

              if ($memberUser) {
                $card->users()->attach($memberId, [
                  'isactive' => '1',
                  'user_create' => $currentUsername,
                  'user_update' => $currentUsername,
                ]);
                $newMemberIds[] = $memberId;

                // Create activity for newly added members
                if (!in_array($memberId, $currentMembers)) {
                  // This is a new member being added
                  // Create notification for the added member - this will also create the activity
                  NotificationsController::createNotification(
                    $memberId,
                    'member_added',
                    $memberUser->firstname . ' ' . $memberUser->lastname . ' has been added as a member on this card',
                    $card->list->board_id,
                    $card->id,
                    [
                      'member_id' => $memberId,
                      'member_name' => $memberUser->firstname . ' ' . $memberUser->lastname,
                      'added_by' => $currentUsername
                    ]
                  );
                }
              }
            }

            // Create activity for removed members
            foreach ($currentMembers as $oldMemberId) {
              if (!in_array($oldMemberId, $newMemberIds)) {
                $removedUser = User::find($oldMemberId);
                $currentUser = User::find($currentUsername);
                if ($removedUser && $currentUser) {
                  // Create notification for member removal - this will also create the activity
                  NotificationsController::createNotification(
                    $oldMemberId,
                    'member_removed',
                    $removedUser->firstname . ' ' . $removedUser->lastname . ' has been removed from this card',
                    $card->list->board_id,
                    $card->id,
                    [
                      'member_id' => $oldMemberId,
                      'member_name' => $removedUser->firstname . ' ' . $removedUser->lastname,
                      'removed_by' => $currentUsername
                    ]
                  );
                }
              }
            }
          } else {
            // All members removed
            foreach ($currentMembers as $oldMemberId) {
              $removedUser = User::find($oldMemberId);
              $currentUser = User::find($currentUsername);
              if ($removedUser && $currentUser) {
                // Create notification for member removal - this will also create the activity
                NotificationsController::createNotification(
                  $oldMemberId,
                  'member_removed',
                  $removedUser->firstname . ' ' . $removedUser->lastname . ' has been removed from this card',
                  $card->list->board_id,
                  $card->id,
                  [
                    'member_id' => $oldMemberId,
                    'member_name' => $removedUser->firstname . ' ' . $removedUser->lastname,
                    'removed_by' => $currentUsername
                  ]
                );
              }
            }
          }
          break;

        case 'attachments':
          // Get existing attachments
          $existingAttachments = $card->attachments()
            ->where('isactive', '1')
            ->get()
            ->keyBy('id');

          $processedIds = [];

          if (is_array($value)) {
            foreach ($value as $att) {
              // Skip if no valid data
              if (! isset($att['id']) && ! isset($att['link']) && ! isset($att['path'])) {
                continue;
              }

              // If attachment has an ID, it already exists in database
              if (isset($att['id']) && $att['id']) {
                $attachmentId = $att['id'];
                $processedIds[] = $attachmentId;

                // Update existing attachment if it's a link (files don't need updates)
                if (isset($att['link']) || (isset($att['type']) && $att['type'] === 'link')) {
                  $existingAttachment = $existingAttachments->get($attachmentId);
                  if ($existingAttachment) {
                    $linkUrl = $att['link'] ?? $att['path'];
                    $existingAttachment->update([
                      'filename' => $att['displayText'] ?? $att['name'] ?? $linkUrl,
                      'file_path' => $linkUrl,
                      'user_update' => $currentUsername,
                    ]);
                  }
                }
              }
              // Create new link attachment (files are created via uploadAttachment endpoint)
              else if (isset($att['link']) || (isset($att['type']) && $att['type'] === 'link' && isset($att['path']))) {
                $linkUrl = $att['link'] ?? $att['path'];

                // Check for duplicate link
                $duplicateLink = $card->attachments()
                  ->where('file_path', $linkUrl)
                  ->where('type', 'link')
                  ->where('isactive', '1')
                  ->first();

                if ($duplicateLink) {
                  return response()->json([
                    'success' => false,
                    'message' => 'This link has already been attached to this card',
                    'duplicate' => true
                  ], 409);
                }

                $newAttachment = $card->attachments()->create([
                  'filename' => $att['displayText'] ?? $att['name'] ?? $linkUrl,
                  'file_path' => $linkUrl,
                  'type' => 'link',
                  'isactive' => '1',
                  'user_create' => $currentUsername,
                  'user_update' => $currentUsername,
                ]);
                $processedIds[] = $newAttachment->id;
              }
            }
          }

          // Mark removed attachments as inactive (soft delete)
          foreach ($existingAttachments as $id => $attachment) {
            if (! in_array($id, $processedIds)) {
              $attachment->update([
                'isactive' => '0',
                'user_update' => $currentUsername,
              ]);
            }
          }
          break;
      }

      // Create notification for card update (skip for members as we handle it separately)
      if ($field !== 'members') {
        Log::info("About to create card update notification for user: $userId, card: " . $card->title . ", field: $field");
        $updateNotificationResult = NotificationsController::createNotification(
          $userId,
          'card_updated',
          'You updated card "' . $card->title . '" (' . $field . ')',
          $card->list->board_id,
          $card->id
        );
        Log::info('Card update notification result: ' . ($updateNotificationResult ? "Success (ID: {$updateNotificationResult->id})" : 'Failed'));
      }

      // Note: Removed createCardActivity call to avoid duplication since NotificationsController already logs to activities table

      return response()->json([
        'success' => true,
        'message' => 'Card updated successfully',
        'field' => $field,
        'value' => $value,
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error updating card: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Upload attachment for a card
   */
  public function uploadAttachment(Request $request)
  {
    try {
      // Validate the request
      $request->validate([
        'attachment' => 'required|file|max:10240', // 10MB max
        'card_id' => 'required|integer|exists:cards,id',
      ]);

      $file = $request->file('attachment');
      $cardId = $request->input('card_id');
      $currentUsername = session('username');

      // Verify user has access to this card
      $user = User::find($currentUsername);
      if (! $user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found',
        ], 403);
      }

      $userId = $user->id;

      // Check if user has access to the card's board
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->find($cardId);

      if (!$card) {
        return response()->json([
          'success' => false,
          'message' => 'Card not found or access denied'
        ], 403);
      }

      // Check if a file with the same name already exists for this card
      $existingAttachment = Attachment::where('card_id', $cardId)
        ->where('filename', $file->getClientOriginalName())
        ->where('isactive', '1')
        ->first();

      if ($existingAttachment) {
        return response()->json([
          'success' => false,
          'message' => 'A file with this name has already been attached to this card',
          'duplicate' => true
        ], 409);
      }

      // Store the file - returns path relative to storage/app/public
      $path = $file->store('attachments', 'public');

      // Save attachment metadata to DB (store relative path only)
      $attachment = Attachment::create([
        'card_id' => $cardId,
        'filename' => $file->getClientOriginalName(),
        'file_path' => $path,
        'type' => $file->getMimeType(),
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Note: Removed createCardActivity call to avoid duplication since NotificationsController already logs to activities table

      // Return full URL path for frontend
      return response()->json([
        'success' => true,
        'attachment' => [
          'id' => $attachment->id,
          'path' => asset('storage/' . $attachment->file_path),
          'name' => $attachment->filename,
          'type' => $attachment->type,
        ]
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    } catch (\Exception $e) {
      Log::error('File upload error: ' . $e->getMessage());
      Log::error($e->getTraceAsString());

      return response()->json([
        'success' => false,
        'message' => 'Error uploading file: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Move a card to a different list or position
   */
  public function moveCard(Request $request, $data)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $cardId = $request->get('card_id'); // Get card ID from request body
    $newListId = $request->get('list_id');
    $newPosition = $request->get('position');

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'list_id' => 'required|integer|exists:lists,id',
      'position' => 'required|integer|min:0',
    ]);

    // Find the card and ensure user has access
    $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($cardId);

    // Check if user is admin or card creator
    $userRole = DB::table('board_user')
      ->where('board_id', $card->list->board_id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    $isAdmin = strtolower($userRole) === 'admin';

    if (!$isAdmin) {
      return response()->json([
        'success' => false,
        'message' => 'Only admins can move cards'
      ], 403);
    }

    // Verify the target list exists and user has access to it
    $targetList = BoardList::whereHas('board.users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($newListId);

    $oldListId = $card->list_id;
    $oldList = $card->list;

    // Remove the card from its old list
    $card->list_id = $newListId;
    $card->user_update = $currentUsername;
    // Temporarily set position to -1 to avoid conflicts
    $card->position = -1;
    $card->save();

    // Get all cards in the target list except the moved card, ordered by position
    $cards = Card::where('list_id', $newListId)
      ->where('isactive', '1')
      ->where('id', '!=', $card->id)
      ->orderBy('position', 'asc')
      ->get();

    // Convert to array and insert the moved card at the new position
    $cardsArr = $cards->all();
    array_splice($cardsArr, $newPosition, 0, [$card]);

    // Update positions for all cards
    foreach ($cardsArr as $index => $c) {
      $c->update(['position' => $index + 1]);
    }

    // Create notification for card move
    if ($oldListId !== $newListId) {
      // Only notify if the user who moved the card is the card creator
      if ($card->user_id && $card->user_id == $userId) {
        NotificationsController::createNotification(
          $userId,
          'card_moved',
          'You moved card "' . $card->title . '" from "' . $oldList->title . '" to "' . $targetList->title . '"',
          $targetList->board_id,
          $card->id
        );
      }

      // Note: Removed notification to other board members as per requirement - only card creator should get notification
      // Note: Removed createCardActivity call to avoid duplication since NotificationsController already logs to activities table
    }

    return response()->json([
      'success' => true,
      'message' => 'Card moved successfully',
      'card' => [
        'id' => $card->id,
        'old_list_id' => $oldListId,
        'new_list_id' => $newListId,
        'new_position' => $newPosition,
      ],
    ]);
  }

  /**
   * Move a list to a different position
   */
  public function moveList(Request $request, $data)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $listId = $request->get('list_id');
    $newBoardId = $request->get('board_id'); // Optional, if moving between boards
    $newPosition = $request->get('position');

    $request->validate([
      'list_id' => 'required|integer|exists:lists,id',
      'board_id' => 'required|integer|exists:boards,id',
      'position' => 'required|integer|min:0',
    ]);

    // Find the list and ensure user has access
    $list = BoardList::whereHas('board.users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($listId);

    // Verify the target board exists and user has access
    $targetBoard = Board::whereHas('users', function ($query) use ($userId) {
      $query->where('user_id', $userId)
        ->where('board_user.isactive', '1');
    })->findOrFail($newBoardId);

    // Check if user is admin of this board
    $userRole = DB::table('board_user')
      ->where('board_id', $newBoardId)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    // Only admins can move lists
    if (!$userRole || strtolower($userRole) !== 'admin') {
      return response()->json([
        'success' => false,
        'message' => 'Only board admins can move lists'
      ], 403);
    }

    $oldBoardId = $list->board_id;
    $oldBoard = $list->board;

    // Remove the list from its old board (if moving between boards)
    $list->board_id = $newBoardId;
    $list->user_update = $currentUsername;
    $list->position = -1;
    $list->save();

    // Get all lists in the target board except the moved list, ordered by position
    $lists = BoardList::where('board_id', $newBoardId)
      ->where('isactive', '1')
      ->where('id', '!=', $list->id)
      ->orderBy('position', 'asc')
      ->get();

    $listsArr = $lists->all();
    array_splice($listsArr, $newPosition, 0, [$list]);

    // Update positions for all lists
    foreach ($listsArr as $index => $l) {
      $l->update(['position' => $index + 1]);
    }

    // Create notification for list move
    if ($oldBoardId !== $newBoardId) {
      // Moving between different boards
      NotificationsController::createNotification(
        $userId,
        'list_moved',
        'You moved list "' . $list->title . '" from board "' . $oldBoard->title . '" to board "' . $targetBoard->title . '"',
        $newBoardId
      );

      // Notify other board members about list move
      $targetBoardMembers = User::whereHas('boards', function ($query) use ($newBoardId) {
        $query->where('board_id', $newBoardId)
          ->where('board_user.isactive', '1');
      })->where('id', '!=', $userId)->get();

      foreach ($targetBoardMembers as $member) {
        NotificationsController::createNotification(
          $member->id,
          'list_moved',
          $user->firstname . ' ' . $user->lastname . ' moved list "' . $list->title . '" from board "' . $oldBoard->title . '" to this board',
          $newBoardId
        );
      }
    } else {
      // Moving within the same board (position change)
      NotificationsController::createNotification(
        $userId,
        'list_reordered',
        'You reordered list "' . $list->title . '" in board "' . $targetBoard->title . '"',
        $newBoardId
      );

      // Notify other board members about list reordering
      $boardMembers = User::whereHas('boards', function ($query) use ($newBoardId) {
        $query->where('board_id', $newBoardId)
          ->where('board_user.isactive', '1');
      })->where('id', '!=', $userId)->get();

      foreach ($boardMembers as $member) {
        NotificationsController::createNotification(
          $member->id,
          'list_reordered',
          $user->firstname . ' ' . $user->lastname . ' reordered list "' . $list->title . '" in board "' . $targetBoard->title . '"',
          $newBoardId
        );
      }
    }

    return response()->json([
      'success' => true,
      'message' => 'List moved successfully',
      'list' => [
        'id' => $list->id,
        'old_board_id' => $oldBoardId,
        'new_board_id' => $newBoardId,
        'new_position' => $newPosition,
      ],
    ]);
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
      'users' => $formattedUsers,
    ]);
  }

  /**
   * Fetch available board members
   */
  public function getBoardUsers($data)
  {
    try {
      // Get current user using session (same as other methods)
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Get board ID from the data array (same pattern as other methods)
      $boardId = $data['idencrypt'];

      // Verify user has access to this board
      $board = Board::whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($boardId);

      // Fetch only users who are members of this specific board
      $users = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
        ->whereHas('boards', function ($query) use ($boardId) {
          $query->where('board_id', $boardId)
            ->where('board_user.isactive', '1');
        })
        ->where('username', '!=', $currentUsername) // Exclude current user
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
        'users' => $formattedUsers,
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Failed to fetch board members: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Create a new comment for a card
   */
  public function getComments(Request $request)
  {
    $cardId = $request->get('card_id');

    if (!$cardId) {
      return response()->json([
        'success' => false,
        'message' => 'Card ID is required'
      ], 400);
    }

    try {
      // Get current user using session
      $currentUsername = session('username');
      $user = User::find($currentUsername);

      if (!$user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found'
        ], 404);
      }

      $userId = $user->id;

      // Verify user has access to this card through the board
      $card = Card::with(['list.board'])
        ->whereHas('list.board.users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        })->find($cardId);

      if (!$card) {
        return response()->json([
          'success' => false,
          'message' => 'Card not found or access denied'
        ], 404);
      }

      // Get comments for this card with user information
      $comments = Comment::with('user')
        ->where('card_id', $cardId)
        ->where('isactive', '1')
        ->orderBy('created_at', 'desc')
        ->get();

      return response()->json([
        'success' => true,
        'comments' => $comments
      ]);
    } catch (\Exception $e) {
      Log::error("Error getting comments: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error loading comments: ' . $e->getMessage()
      ], 500);
    }
  }

  public function createComment(Request $request)
  {
    // Get current user using session (consistent with other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);

    if (!$user) {
      return response()->json([
        'success' => false,
        'message' => 'User not found'
      ], 404);
    }

    $userId = $user->id;

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'comment_content' => 'required|string|max:1000',
    ]);

    try {
      $cardId = $request->get('card_id');
      $content = $request->get('comment_content');

      Log::info("Creating comment - Card ID: $cardId, User: $currentUsername, Content: " . substr($content, 0, 50));

      // First, verify the card exists and get basic info
      $cardExists = Card::find($cardId);
      if (!$cardExists) {
        Log::warning("Card not found: $cardId");
        return response()->json([
          'success' => false,
          'message' => 'Card not found'
        ], 404);
      }

      // Load the card with all necessary relationships
      $card = Card::with(['list.board', 'users'])
        ->where('id', $cardId)
        ->first();

      if (!$card || !$card->list || !$card->list->board) {
        Log::error("Card relationships not loaded properly. Card ID: $cardId");
        return response()->json([
          'success' => false,
          'message' => 'Card data incomplete - relationships not found'
        ], 500);
      }

      // Verify user has access to this board
      $hasAccess = DB::table('board_user')
        ->where('board_id', $card->list->board->id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->exists();

      if (!$hasAccess) {
        return response()->json([
          'success' => false,
          'message' => 'Access denied to this board'
        ], 403);
      }

      // Create the new comment
      $comment = Comment::create([
        'card_id' => $cardId,
        'user_id' => $userId,
        'content' => $content,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Load user relationship
      $comment->load('user');

      // Process mentions in the comment content
      $mentionedUsers = NotificationsController::processMentions(
        $content,
        $cardId,
        $card->list->board->id,
        $userId,
        $comment->id
      );

      // Create notification for comment creation
      Log::info("About to create comment notification for user: $userId, card: " . $card->title);
      $commentNotificationResult = NotificationsController::createNotification(
        $userId,
        'comment_added',
        'You added a comment to card "' . $card->title . '"',
        $card->list->board->id,
        $card->id
      );
      Log::info("Comment notification result: " . ($commentNotificationResult ? "Success (ID: {$commentNotificationResult->id})" : "Failed"));

      // Get board ID safely
      $boardId = $card->list && $card->list->board ? $card->list->board->id : null;

      if ($boardId) {
        // Notify other board members and card members about new comment
        $cardMembers = $card->users()->where('user_id', '!=', $userId)->pluck('user_id');
        $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
          $query->where('board_id', $boardId)
            ->where('board_user.isactive', '1');
        })->where('id', '!=', $userId)->pluck('id');

        // Combine and get unique user IDs to notify (exclude mentioned users)
        $usersToNotify = $cardMembers->merge($boardMembers)->unique()->diff($mentionedUsers);

        foreach ($usersToNotify as $memberId) {
          NotificationsController::createNotification(
            $memberId,
            'comment_added',
            $user->firstname . ' ' . $user->lastname . ' commented on card "' . $card->title . '"',
            $boardId,
            $card->id
          );
        }
      } else {
        Log::warning("Cannot create notifications - board ID not found for card: $cardId");
      }

      return response()->json([
        'success' => true,
        'message' => 'Comment added successfully',
        'comment' => [
          'id' => $comment->id,
          'content' => NotificationsController::formatMentionsInContent($comment->content),
          'raw_content' => $comment->content,
          'created_at' => $comment->created_at,
          'mentioned_users' => $mentionedUsers,
          'user' => [
            'id' => $comment->user ? $comment->user->id : $userId,
            'name' => $comment->user ? ($comment->user->firstname . ' ' . $comment->user->lastname) : $currentUsername,
            'image' => $comment->user && $comment->user->image ? asset('storage/' . $comment->user->image) : asset('assets/img/team-2.jpg')
          ],
          'user_create' => $currentUsername,
          'created_at' => $comment->created_at->format('Y-m-d H:i:s')
        ]
      ]);
    } catch (\Exception $e) {
      Log::error("Error creating comment: " . $e->getMessage());
      Log::error("Stack trace: " . $e->getTraceAsString());
      return response()->json([
        'success' => false,
        'message' => 'Error creating comment: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Archive a card (soft delete)
   */
  public function archiveCard(Request $request)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $cardId = $request->get('card_id');

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
    ]);

    try {
      // Find the card and ensure user has access
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($cardId);

      // Check if user is admin or card creator
      $userRole = DB::table('board_user')
        ->where('board_id', $card->list->board_id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');

      $isAdmin = strtolower($userRole) === 'admin';

      if (!$isAdmin) {
        return response()->json([
          'success' => false,
          'message' => 'Only admins can archive cards'
        ], 403);
      }

      // Store card title for notification
      $cardTitle = $card->title;
      $boardId = $card->list->board_id;

      // Set card as inactive (archived)
      $card->update([
        'isactive' => '0',
        'user_update' => $currentUsername,
      ]);

      // Create notification for card archive
      Log::info("About to create card archive notification for user: $userId, card: " . $cardTitle);
      $archiveNotificationResult = NotificationsController::createNotification(
        $userId,
        'card_archived',
        'You archived card "' . $cardTitle . '"',
        $boardId,
        $card->id
      );
      Log::info('Card archive notification result: ' . ($archiveNotificationResult ? "Success (ID: {$archiveNotificationResult->id})" : 'Failed'));

      return response()->json([
        'success' => true,
        'message' => 'Card archived successfully',
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error archiving card: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Delete a card permanently
   */
  public function deleteCard(Request $request)
  {
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $cardId = $request->get('card_id');

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
    ]);

    try {
      // Find the card and ensure user has access (only for admin or card creator)
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($cardId);

      // Store card title for notification before deleting
      $cardTitle = $card->title;
      $boardId = $card->list->board_id;

      // Create notification for card deletion
      Log::info("About to create card delete notification for user: $userId, card: " . $cardTitle);
      $deleteNotificationResult = NotificationsController::createNotification(
        $userId,
        'card_deleted',
        'You deleted card "' . $cardTitle . '"',
        $boardId,
        null // Card ID will be null since card is being deleted
      );
      Log::info('Card delete notification result: ' . ($deleteNotificationResult ? "Success (ID: {$deleteNotificationResult->id})" : 'Failed'));

      // Permanently delete the card
      $card->delete();

      return response()->json([
        'success' => true,
        'message' => 'Card deleted successfully',
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error deleting card: ' . $e->getMessage(),
      ], 500);
    }
  }

  public function addBoardMember(Request $request)
  {
    $currentUsername = session('username');
    $boardId = $request->get('board_id');
    $userId = $request->get('user_id');
    $role = $request->get('role', 'member'); // default to member

    $board = Board::findOrFail($boardId);

    // Only allow if current user is admin/owner
    $currentUserId = auth()->user()->id;
    if (! $board->isAdmin($currentUserId)) {
      return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
    }

    // Attach user to board
    $board->users()->attach($userId, [
      'role_in_board' => $role,
      'isactive' => '1',
      'user_create' => $currentUsername,
      'user_update' => $currentUsername,
    ]);

    return response()->json(['success' => true]);
  }

  public function removeBoardMember(Request $request)
  {
    $currentUsername = session('username');
    $boardId = $request->get('board_id');
    $userId = $request->get('user_id');

    $board = Board::findOrFail($boardId);

    // Only allow if current user is admin/owner
    $currentUserId = auth()->user()->id;
    if (! $board->isAdmin($currentUserId)) {
      return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
    }

    // Soft remove: set isactive to 0
    $board->users()->updateExistingPivot($userId, [
      'isactive' => '0',
      'user_update' => $currentUsername,
    ]);

    return response()->json(['success' => true]);
  }

  public function setBoardRole(Request $request)
  {
    $currentUsername = session('username');
    $boardId = $request->get('board_id');
    $userId = $request->get('user_id');
    $role = $request->get('role');

    $board = Board::findOrFail($boardId);

    // Only allow if current user is admin/owner
    $currentUserId = auth()->user()->id;
    if (! $board->isAdmin($currentUserId)) {
      return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
    }

    // Update role
    $board->users()->updateExistingPivot($userId, [
      'role_in_board' => $role,
      'user_update' => $currentUsername,
    ]);

    return response()->json(['success' => true]);
  }

  public function manageBoardMember(Request $request)
  {
    // AJAX: Add board member
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'add_board_member') {
      return $this->addBoardMember(request());
    }

    // AJAX: Remove board member
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'remove_board_member') {
      return $this->removeBoardMember(request());
    }

    // AJAX: Change board member role
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'set_board_role') {
      return $this->setBoardRole(request());
    }
  }

  /**
   * Create activity record for card actions
   */
  private function createCardActivity($cardId, $action, $details = [], $username = null)
  {
    try {
      if (!$username) {
        $username = session('username');
      }

      // Get card info for activity
      $card = Card::with('list')->find($cardId);
      if (!$card) {
        return;
      }

      Activity::create([
        'user_id' => $details['user_id'] ?? null,
        'board_id' => $card->list->board_id,
        'card_id' => $cardId,
        'action' => $action,
        'description' => $this->generateActivityDescription($action, $details, $username, $card),
        'details' => json_encode($details),
        'isactive' => '1',
        'user_create' => $username,
        'user_update' => $username,
      ]);
    } catch (\Exception $e) {
      Log::error('Failed to create card activity: ' . $e->getMessage());
    }
  }

  /**
   * Generate activity description based on action
   */
  private function generateActivityDescription($action, $details, $username, $card)
  {
    switch ($action) {
      case 'card_created':
        // Use consistent description format with NotificationsController
        return "created card \"{$card->title}\"";

      case 'card_updated':
        $field = $details['field'] ?? '';
        switch ($field) {
          case 'title':
            return "{$username} changed the title";
          case 'description':
            return "{$username} updated the description";
          case 'due_date':
            return "{$username} changed the due date";
          case 'members':
            return "{$username} updated team members";
          case 'attachments':
            return "{$username} updated attachments";
          default:
            return "{$username} updated the card";
        }

      case 'card_moved':
        $fromList = $details['from_list'] ?? 'list';
        $toList = $details['to_list'] ?? 'list';
        return "{$username} moved this card from {$fromList} to {$toList}";

      case 'member_added':
        $memberName = $details['member_name'] ?? 'member';
        return "{$memberName} has been added as a member on this card";

      case 'member_removed':
        $memberName = $details['member_name'] ?? 'member';
        $removedBy = $details['removed_by'] ?? $username;
        $removedByUser = User::find($removedBy);
        $removedByName = $removedByUser ? $removedByUser->firstname . ' ' . $removedByUser->lastname : $removedBy;
        return "{$removedByName} removed {$memberName} from this card";

      default:
        return "{$username} {$action}";
    }
  }

  /**
   * Get board members for mention autocomplete
   */
  public function getMembersForMention(Request $request)
  {
    try {
      $query = $request->get('query', '');
      $boardId = $request->get('board_id');

      // Get current user using session (consistent with other methods)
      $currentUsername = session('username');
      if (!$currentUsername) {
        Log::info('No username in session for mention');
        return response()->json([]);
      }

      $user = User::find($currentUsername);
      if (!$user) {
        Log::info('User not found for mention: ' . $currentUsername);
        return response()->json([]);
      }

      $userId = $user->id;
      Log::info("Getting members for mention - User: $userId, Query: '$query', Board: $boardId");

      // Build query for board members
      if ($boardId) {
        $membersQuery = User::whereHas('boards', function ($q) use ($boardId) {
          $q->where('board_id', $boardId)->where('board_user.isactive', '1');
        });
      } else {
        // If no specific board, get all active users
        $membersQuery = User::query();
      }

      // Filter by search query
      if ($query) {
        $membersQuery->where(function ($q) use ($query) {
          $q->where('firstname', 'like', '%' . $query . '%')
            ->orWhere('lastname', 'like', '%' . $query . '%')
            ->orWhere('username', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', $query . '%');
        });
      }

      // Exclude current user and limit results
      $members = $membersQuery->where('id', '!=', $userId)
        ->where('isactive', '1')
        ->limit(10)
        ->get(['id', 'firstname', 'lastname', 'username', 'email', 'image']);

      Log::info("Found " . $members->count() . " members for mention");

      // Format response
      $formattedMembers = $members->map(function ($user) {
        return [
          'id' => $user->id,
          'name' => trim($user->firstname . ' ' . $user->lastname),
          'username' => $user->username,
          'email' => $user->email,
          'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg')
        ];
      });

      return response()->json($formattedMembers);

      Log::info("Found " . $members->count() . " members for mention");

      // Format response
      $formattedMembers = $members->map(function ($user) {
        return [
          'id' => $user->id,
          'name' => trim($user->firstname . ' ' . $user->lastname),
          'username' => $user->username,
          'email' => $user->email,
          'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg')
        ];
      });

      return response()->json($formattedMembers);
    } catch (\Exception $e) {
      Log::error('Error getting members for mention: ' . $e->getMessage());
      return response()->json([]);
    }
  }

  /**
   * Get card data for modal view from dashboard
   */
  public function getCardForModal(Request $request, $cardId)
  {
    try {
      // Get current user using session
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Find the card and ensure user has access through board membership
      $card = Card::with([
        'list.board',
        'users' => function ($query) {
          $query->wherePivot('isactive', '1');
        },
        'comments' => function ($query) {
          $query->with('user')
            ->where('isactive', '1')
            ->orderBy('created_at', 'desc');
        },
        'attachments',
        'activities' => function ($query) {
          $query->with('user')
            ->where('isactive', '1')
            ->orderBy('created_at', 'desc');
        },
      ])
        ->whereHas('list.board.users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        })
        ->findOrFail($cardId);

      // Get current user's role in the board
      $userRole = DB::table('board_user')
        ->where('board_id', $card->list->board_id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');

      // Check if current user is the card creator
      $cardCreatorUser = User::where('username', $card->user_create)->first();
      $cardCreatorUserId = $cardCreatorUser ? $cardCreatorUser->id : null;
      $isCardCreator = ($userId == $cardCreatorUserId);
      $isAdmin = strtolower($userRole) === 'admin';

      // Determine if user can edit card (admin or card creator)
      $canEdit = $isAdmin || $isCardCreator;

      // Determine priority based on due date
      $priority = 'normal';
      $priorityColor = '#1890FF';
      $priorityText = 'NORMAL';

      if ($card->due_date) {
        $dueDate = \Carbon\Carbon::parse($card->due_date);
        $now = \Carbon\Carbon::now();
        $daysDiff = $now->diffInDays($dueDate, false);

        if ($dueDate->isPast()) {
          $priority = 'urgent';
          $priorityColor = '#ff4d4f';
          $priorityText = 'URGENT';
        } elseif ($daysDiff <= 3) {
          $priority = 'high';
          $priorityColor = '#fa8c16';
          $priorityText = 'HIGH';
        } elseif ($daysDiff <= 7) {
          $priority = 'medium';
          $priorityColor = '#faad14';
          $priorityText = 'MEDIUM';
        }
      }

      // Get board members for assignments
      $boardMembers = User::join('board_user', 'users.id', '=', 'board_user.user_id')
        ->where('board_user.board_id', $card->list->board_id)
        ->where('board_user.isactive', '1')
        ->select([
          'users.id',
          'users.username',
          'users.firstname',
          'users.lastname',
          'users.email',
          'users.image',
          'board_user.role_in_board'
        ])
        ->get();

      return response()->json([
        'success' => true,
        'current_user_id' => $userId,
        'card' => [
          'id' => $card->id,
          'title' => $card->title,
          'description' => $card->description,
          'due_date' => $card->due_date,
          'created_at' => $card->created_at,
          'updated_at' => $card->updated_at,
          'priority' => $priority,
          'priority_color' => $priorityColor,
          'priority_text' => $priorityText,
          'can_edit' => $canEdit,
          'list' => [
            'id' => $card->list->id,
            'title' => $card->list->title,
            'board' => [
              'id' => $card->list->board->id,
              'title' => $card->list->board->title
            ]
          ],
          'users' => $card->users->map(function ($user) {
            return [
              'id' => $user->id,
              'name' => trim($user->firstname . ' ' . $user->lastname),
              'username' => $user->username,
              'email' => $user->email,
              'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg')
            ];
          }),
          'comments' => $card->comments->map(function ($comment) {
            return [
              'id' => $comment->id,
              'comment' => $comment->comment,
              'created_at' => $comment->created_at->diffForHumans(),
              'user' => [
                'name' => $comment->user ? trim($comment->user->firstname . ' ' . $comment->user->lastname) : 'Unknown',
                'image' => $comment->user && $comment->user->image ? asset('storage/' . $comment->user->image) : asset('assets/img/team-2.jpg')
              ]
            ];
          }),
          'attachments' => $card->attachments->map(function ($attachment) {
            return [
              'id' => $attachment->id,
              'name' => $attachment->name,
              'file_path' => asset('storage/' . $attachment->file_path),
              'file_size' => $attachment->file_size,
              'file_type' => $attachment->file_type,
              'uploaded_at' => $attachment->created_at->diffForHumans()
            ];
          }),
          'activities' => $card->activities->map(function ($activity) {
            return [
              'id' => $activity->id,
              'description' => $activity->description,
              'action' => $activity->action,
              'created_at' => $activity->created_at->diffForHumans(),
              'user' => [
                'name' => $activity->user ? trim($activity->user->firstname . ' ' . $activity->user->lastname) : 'Unknown'
              ]
            ];
          })
        ],
        'board_members' => $boardMembers->map(function ($member) {
          return [
            'id' => $member->id,
            'name' => trim($member->firstname . ' ' . $member->lastname),
            'username' => $member->username,
            'email' => $member->email,
            'image' => $member->image ? asset('storage/' . $member->image) : asset('assets/img/team-2.jpg'),
            'role' => $member->role_in_board
          ];
        })
      ]);

    } catch (\Exception $e) {
      Log::error('Error getting card for modal: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Card not found or access denied'
      ], 404);
    }
  }
}
