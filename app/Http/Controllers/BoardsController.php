<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Activity;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\Comment;
use App\Models\CommentReply;
use App\Models\CommentReaction;
use App\Models\User;
use App\Models\CustomField;
use App\Http\Controllers\NotificationsController;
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

    // Get board members (users who are members of this board)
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

    // Map board members for display with role information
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

    // Get ALL active users in the system (for board member management dropdown)
    $allUsers = DB::table('users')
      ->select('id', 'username', 'firstname', 'lastname', 'email', 'image')
      ->where('isactive', '1')
      ->where('username', '!=', $currentUsername)
      ->orderBy('firstname', 'asc')
      ->get();

    $data['all_available_users'] = $allUsers->map(function ($userItem) {
      return [
        'id' => $userItem->id,
        'username' => $userItem->username,
        'name' => $userItem->firstname . ' ' . $userItem->lastname,
        'email' => $userItem->email,
        'image' => $userItem->image ? asset('storage/' . $userItem->image) : asset('assets/img/team-2.jpg'),
      ];
    });

    // For card member selection, only show board members (excluding current user)
    $data['available_users'] = $boardMembers
      ->filter(function ($userItem) use ($currentUsername) {
        return $userItem->username !== $currentUsername;
      })
      ->map(function ($userItem) {
        return [
          'id' => $userItem->id,
          'username' => $userItem->username,
          'name' => $userItem->firstname . ' ' . $userItem->lastname,
          'email' => $userItem->email,
          'image' => $userItem->image ? asset('storage/' . $userItem->image) : asset('assets/img/team-2.jpg'),
        ];
      })
      ->values(); // Re-index array after filtering

    $board = $data['board'];

    $data['board_owner'] = $board->user_create;

    $currentUserBoardPivot = DB::table('board_user')
      ->where('board_id', $data['board']->id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->first();
    $data['current_user_role'] = $currentUserBoardPivot ? strtolower($currentUserBoardPivot->role_in_board) : null;



    // Archived cards: admin melihat semua, non-admin hanya kartu yang dia jadi member
    if ($isAdmin) {
      $data['archived_cards'] = $board->cards()
        ->where('cards.isactive', '0')
        ->get();
    } else {
      $data['archived_cards'] = $board->cards()
        ->where('cards.isactive', '0')
        ->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('card_user.isactive', '1');
        })
        ->get();
    }

    $data['archived_lists'] = $board->lists()->where('lists.isactive', '0')->get();

    // Tambah daftar board lain yang bisa dijadikan target pemindahan (user sebagai admin), exclude current board
    $adminBoards = Board::active()
      ->where('id', '!=', $id)
      ->whereHas('users', function ($q) use ($userId) {
        $q->where('user_id', $userId)
          ->where('board_user.isactive', '1')
          ->where('board_user.role_in_board', 'admin');
      })
      ->orderBy('title', 'asc')
      ->get(['id', 'title']);
    $data['movable_boards'] = $adminBoards;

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
    // DEBUG: Log all incoming requests
    \Log::info('🔍 BoardsController::update() called', [
      'is_ajax' => request()->ajax(),
      'method' => request()->method(),
      'has_action' => request()->has('action'),
      'action' => request()->get('action'),
      'has_title' => request()->has('title'),
      'has_card_id' => request()->has('card_id'),
      'has_field' => request()->has('field'),
      'all_params' => request()->all()
    ]);

    // AJAX: Update board (full edit)
    if (request()->ajax() && request()->has('title')) {
      \Log::info('📝 Routing to updateBoard()');
      return $this->updateBoard(request(), $data);
    }

    // AJAX: Move card
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_card') {
      \Log::info('📝 Routing to moveCard()');
      return $this->moveCard(request(), $data);
    }

    // AJAX: Move list
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_list') {
      \Log::info('📝 Routing to moveList()');
      return $this->moveList(request(), $data);
    }

    // AJAX: Update board title
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_board_title') {
      \Log::info('📝 Routing to updateBoardTitle()');
      return $this->updateBoardTitle(request(), $data);
    }

    // AJAX: Update list title
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_list_title') {
      \Log::info('📝 Routing to updateListTitle()');
      return $this->updateListTitle(request(), $data);
    }

    // AJAX: Update card details
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_card') {
      \Log::info('📝 Routing to updateCard()');
      return $this->updateCard(request(), $data);
    }

    // DEBUG: If no condition matched
    \Log::warning('⚠️ No routing condition matched in update()', [
      'is_ajax' => request()->ajax(),
      'action' => request()->get('action'),
      'has_action' => request()->has('action')
    ]);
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

      // Notify other board members about board archive (excluding the archiver)
      $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
        $query->where('board_id', $boardId)
          ->where('board_user.isactive', '1');
      })->where('id', '!=', $userId)->get();

      foreach ($boardMembers as $member) {
        NotificationsController::createNotification(
          $member->id,
          'board_archived',
          $user->firstname . ' ' . $user->lastname . ' archived board "' . $board->title . '"',
          $board->id
        );
      }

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
        $query->with(['user', 'replies.user', 'reactions.user'])
          ->where('isactive', '1')
          ->orderBy('created_at', 'desc');
      },
      'attachments',
      'customFields' => function ($query) {
        $query->where('isactive', '1')
          ->orderBy('created_at', 'asc');
      },
      'activities' => function ($query) use ($userId) {
        $query->with('user')
          ->where('isactive', '1')
          ->where(function ($q) use ($userId) {
            // Show global activities (user_id = null) OR user-specific activities
            $q->whereNull('user_id')
              ->orWhere('user_id', $userId);
          })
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
              'original_message' => $comment->original_message, // Include original_message for reply context
              'created_at' => $comment->created_at,
              'user_create' => $comment->user_create,
              'user' => $comment->user ? [
                'id' => $comment->user->id,
                'name' => trim($comment->user->firstname . ' ' . $comment->user->lastname),
                'email' => $comment->user->email,
                'image' => $comment->user->image ? asset('storage/' . $comment->user->image) : asset('assets/img/team-2.jpg')
              ] : null,
              'replies' => $comment->replies->map(function ($reply) {
                return [
                  'id' => $reply->id,
                  'content' => $reply->content,
                  'created_at' => $reply->created_at,
                  'user' => $reply->user ? [
                    'id' => $reply->user->id,
                    'name' => trim($reply->user->firstname . ' ' . $reply->user->lastname),
                    'image' => $reply->user->image ? asset('storage/' . $reply->user->image) : asset('assets/img/team-2.jpg')
                  ] : null,
                  'child_replies' => $this->mapChildReplies($reply->childReplies)
                ];
              }),
              'reactions' => $comment->reactions->groupBy('emoji')->map(function ($reactions, $emoji) {
                $currentUserId = auth()->user()->id ?? session('userId');
                $userReacted = $reactions->contains('user_id', $currentUserId);

                return [
                  'emoji' => $emoji,
                  'count' => $reactions->count(),
                  'user_reacted' => $userReacted,
                  'users' => $reactions->map(function ($reaction) {
                    return [
                      'id' => $reaction->user->id,
                      'name' => trim($reaction->user->firstname . ' ' . $reaction->user->lastname)
                    ];
                  })
                ];
              })->values()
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
        'custom_fields' => $card->customFields
          ->where('isactive', '1')
          ->map(function ($field) {
            return [
              'id' => $field->id,
              'name' => $field->name,
              'type' => $field->type,
              'value' => $field->value,
              'created_at' => $field->created_at->format('Y-m-d H:i'),
            ];
          })->values(),
        'activities' => $card->activities
          ->where('isactive', '1')
          ->sortByDesc('created_at') // Sort by newest first
          ->map(function ($activity) {
            // No need for groupBy anymore since we only create one activity per action (not per user)

            // Parse data if it's a JSON string
            $data = $activity->data ?? '{}';
            if (is_string($data)) {
              $data = json_decode($data, true) ?? [];
            }

            // Format the description (convert quotes to bold)
            // Description no longer contains username, so no need to remove it
            $formattedDescription = \App\Helpers\NotificationHelper::formatDescriptionWithoutRemovingActor($activity->description);

            return [
              'id' => $activity->id,
              'action' => $activity->action,
              'description' => $formattedDescription,
              'data' => $data,
              'created_at' => $activity->created_at,
              'user_create' => $activity->user_create,
              'user' => $activity->actor ? [
                'id' => $activity->actor->id,
                'name' => trim($activity->actor->firstname . ' ' . $activity->actor->lastname),
                'email' => $activity->actor->email,
                'image' => $activity->actor->image ? asset('storage/' . $activity->actor->image) : asset('assets/img/team-2.jpg')
              ] : null
            ];
          })
          ->values(), // Reset array keys after groupBy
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
        'days_until_due' => $card->due_date ? $daysUntilDue : null,
        'reminder' => $card->reminder ?? 'None',
        'reminder_sent' => $card->reminder_sent ?? false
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

    // Notify other board members about new list (excluding the creator)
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
        'background' => 'nullable|string',
        'background_type' => 'required|string|in:color,image',
        'custom_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        'member_ids' => 'nullable|string',
      ], [
        'title.required' => 'Judul board wajib diisi.',
        'title.max' => 'Judul board tidak boleh lebih dari 150 karakter.',
        'background_type.required' => 'Silakan pilih jenis latar belakang.',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    try {
      $imagePath = null;
      $backgroundType = $request->get('background_type');

      // Handle custom image upload
      if ($backgroundType === 'image' && $request->hasFile('custom_image')) {
        $image = $request->file('custom_image');
        $imageName = 'board_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $imagePath = $image->storeAs('boards', $imageName, 'public');
      } else {
        // Use color background class
        $imagePath = $request->get('background');
      }

      // Create the new board
      $board = Board::create([
        'title' => $request->get('title'),
        'image_path' => $imagePath, // Store either the background class or image path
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

      // Note: No notification created for board creation - user already knows they created it
      // Other members will be notified when they are added to the board

      return response()->json([
        'success' => true,
        'message' => 'Board created successfully',
        'board' => [
          'id' => $board->id,
          'title' => $board->title,
          'background' => $board->image_path,
          'background_type' => $backgroundType,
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
   * Update an existing board
   */
  public function updateBoard(Request $request, $data)
  {
    // Get current user using session (consistent with other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;

    // Get board ID from route parameter
    $boardId = $data['idencrypt'];

    // Validate input
    try {
      $request->validate([
        'title' => 'required|string|max:150',
        'background' => 'nullable|string',
        'background_type' => 'required|string|in:color,image',
        'custom_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        'member_ids' => 'nullable|string',
      ], [
        'title.required' => 'Judul board wajib diisi.',
        'title.max' => 'Judul board tidak boleh lebih dari 150 karakter.',
        'background_type.required' => 'Silakan pilih jenis latar belakang.',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    try {
      // Find the board and ensure user has admin access
      $board = Board::whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1')
          ->where('board_user.role_in_board', 'admin'); // Only admin can edit
      })->findOrFail($boardId);

      $backgroundType = $request->get('background_type');
      $imagePath = $board->image_path; // Keep existing image path by default

      // Handle custom image upload
      if ($backgroundType === 'image' && $request->hasFile('custom_image')) {
        // Delete old image if it was a custom upload
        if ($board->image_path && !str_starts_with($board->image_path, '#')) {
          $oldImagePath = public_path('storage/' . $board->image_path);
          if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
          }
        }

        // Upload new image
        $image = $request->file('custom_image');
        $imageName = 'board_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $imagePath = $image->storeAs('boards', $imageName, 'public');
      } else if ($backgroundType === 'color') {
        // Delete old image if switching to color
        if ($board->image_path && !str_starts_with($board->image_path, '#')) {
          $oldImagePath = public_path('storage/' . $board->image_path);
          if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
          }
        }
        // Use color background
        $imagePath = $request->get('background');
      }

      // Update the board
      $board->update([
        'title' => $request->get('title'),
        'image_path' => $imagePath,
        'user_update' => $currentUsername,
      ]);

      // Handle member updates if provided
      $memberIds = $request->get('member_ids');
      if ($memberIds !== null) {
        $newMemberIdArray = [];
        if (!empty($memberIds)) {
          $newMemberIdArray = explode(',', $memberIds);
          $newMemberIdArray = array_map('intval', array_filter(array_map('trim', $newMemberIdArray)));
        }

        // Get current board members (excluding admins)
        $currentMembers = $board->users()
          ->wherePivot('role_in_board', 'member')
          ->wherePivot('isactive', '1')
          ->pluck('user_id')
          ->toArray();

        // Find members to add
        $membersToAdd = array_diff($newMemberIdArray, $currentMembers);

        // Find members to remove
        $membersToRemove = array_diff($currentMembers, $newMemberIdArray);

        // Add new members
        foreach ($membersToAdd as $memberId) {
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

        // Remove members
        foreach ($membersToRemove as $memberId) {
          $board->users()->updateExistingPivot($memberId, [
            'isactive' => '0',
            'user_update' => $currentUsername,
          ]);

          // Create notification for removed user
          NotificationsController::createNotification(
            $memberId,
            'user_removed',
            $user->firstname . ' ' . $user->lastname . ' removed you from board "' . $board->title . '"',
            $board->id
          );
        }
      }

      return response()->json([
        'success' => true,
        'message' => 'Board updated successfully',
        'board' => [
          'id' => $board->id,
          'title' => $board->title,
          'background' => $board->image_path,
          'background_type' => $backgroundType,
        ],
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error updating board: ' . $e->getMessage(),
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
        'custom_fields' => 'nullable|json',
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

      // Handle custom fields (if any)
      if ($request->has('custom_fields')) {
        $customFieldsJson = $request->input('custom_fields');
        $customFields = json_decode($customFieldsJson, true);

        if (is_array($customFields) && !empty($customFields)) {
          foreach ($customFields as $field) {
            // Validate field structure
            if (isset($field['name']) && isset($field['type'])) {
              // Create custom field (no separate notification during card creation)
              CustomField::create([
                'card_id' => $card->id,
                'name' => $field['name'],
                'type' => $field['type'],
                'value' => $field['value'] ?? '',
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => $currentUsername,
              ]);
              // Note: No separate notification for custom fields added during card creation
              // The "card created" notification is sufficient
            }
          }
        }
      }

      // Record activity for board admins and card members (including the creator for activity history)
      // Board admins can see all cards, card members are assigned to this specific card
      $boardId = $list->board_id;

      // Get board admins
      $boardAdmins = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('role_in_board', 'admin')
        ->where('isactive', '1')
        ->pluck('user_id');

      // Get card members (users assigned to this card)
      $cardMembers = $card->users()->pluck('user_id');

      // Combine and get unique user IDs to notify
      $usersToNotify = $boardAdmins->merge($cardMembers)->unique();

      // Format description with bold formatting
      $userName = '<strong>' . trim($user->firstname . ' ' . $user->lastname) . '</strong>';
      $cardDescription = $userName . ' created card <strong>"' . htmlspecialchars($card->title) . '"</strong>';

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_created',
          $cardDescription,
          $boardId,
          $card->id
        );
      }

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

    // Store old title for notification
    $oldTitle = $board->title;

    // Update the board title
    $board->update([
      'title' => $newTitle,
      'user_update' => $currentUsername,
    ]);

    // Notify all board members (excluding the person who updated it)
    $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
      $query->where('board_id', $boardId)
        ->where('board_user.isactive', '1');
    })->where('id', '!=', $userId)->get();

    foreach ($boardMembers as $member) {
      NotificationsController::createNotification(
        $member->id,
        'board_updated',
        "updated board title from \"{$oldTitle}\" to \"{$newTitle}\"",
        $boardId
      );
    }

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

    // Store old title for notification
    $oldTitle = $list->title;

    // Update the list title
    $list->update([
      'title' => $newTitle,
      'user_update' => $currentUsername,
    ]);

    // Notify all board members (excluding the person who updated it)
    $boardMembers = User::whereHas('boards', function ($query) use ($list) {
      $query->where('board_id', $list->board_id)
        ->where('board_user.isactive', '1');
    })->where('id', '!=', $userId)->get();

    foreach ($boardMembers as $member) {
      NotificationsController::createNotification(
        $member->id,
        'list_updated',
        "updated list title from \"{$oldTitle}\" to \"{$newTitle}\"",
        $list->board_id
      );
    }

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
    // DEBUG: Log entry to updateCard
    \Log::info('🎯 updateCard() called', [
      'card_id' => $request->get('card_id'),
      'field' => $request->get('field'),
      'value' => $request->get('value'),
      'all_input' => $request->all()
    ]);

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
      'field' => 'required|string|in:title,description,due_date,members,attachments,custom_fields',
      'value' => 'nullable',
    ]);

    \Log::info('✅ Validation passed in updateCard()');

    try {
      // Find the card and ensure user has access
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($cardId);

      // Store old value before updating
      $oldValue = null;
      if (in_array($field, ['title', 'description', 'due_date'])) {
        $oldValue = $card->{$field};
        \Log::info('📝 Stored old value', ['field' => $field, 'oldValue' => $oldValue]);
      }

      // Update based on field type
      switch ($field) {
        case 'title':
          \Log::info('📌 Case title: Updating card title');
          $request->validate(['value' => 'required|string|max:150']);
          $card->update([
            'title' => $value,
            'user_update' => $currentUsername,
          ]);
          \Log::info('✅ Card title updated successfully');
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
            'reminder_sent' => false, // Reset reminder when due date changes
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
                
                // Record activity for ALL card members and board admins (including the uploader)
                // Filtering of own actions happens in display layer
                $boardId = $card->list->board_id;
                
                // Get all card members
                $cardMembers = $card->users()->pluck('user_id');
                
                // Get all board admins
                $boardAdmins = DB::table('board_user')
                  ->where('board_id', $boardId)
                  ->where('role_in_board', 'admin')
                  ->where('isactive', '1')
                  ->pluck('user_id');

                // Combine card members and board admins, get unique user IDs to notify
                $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

                foreach ($usersToNotify as $memberId) {
                  NotificationsController::createNotification(
                    $memberId,
                    'attachment_added',
                    'added link "' . $newAttachment->filename . '" to card "' . $card->title . '"',
                    $boardId,
                    $card->id
                  );
                }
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

        case 'custom_fields':
          // Validate custom fields structure
          if (!is_array($value)) {
            return response()->json([
              'success' => false,
              'message' => 'Custom fields must be an array',
            ], 400);
          }

          // Get existing custom fields
          $existingCustomFields = $card->customFields()
            ->where('isactive', '1')
            ->get()
            ->keyBy('id');

          $processedIds = [];

          foreach ($value as $field) {
            // Validate required fields for new custom field
            if (!isset($field['name']) || !isset($field['type'])) {
              continue;
            }

            // If custom field has an ID, update existing one
            if (isset($field['id']) && $field['id']) {
              $customFieldId = $field['id'];
              $processedIds[] = $customFieldId;

              $existingField = $existingCustomFields->get($customFieldId);
              if ($existingField) {
                $existingField->update([
                  'field_name' => $field['name'],
                  'field_type' => $field['type'],
                  'field_value' => $field['value'] ?? null,
                  'user_update' => $currentUsername,
                ]);
              }
            }
            // Create new custom field
            else {
              $newCustomField = $card->customFields()->create([
                'field_name' => $field['name'],
                'field_type' => $field['type'],
                'field_value' => $field['value'] ?? null,
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => $currentUsername,
              ]);
              $processedIds[] = $newCustomField->id;
            }
          }

          // Mark removed custom fields as inactive (soft delete)
          foreach ($existingCustomFields as $id => $customField) {
            if (!in_array($id, $processedIds)) {
              $customField->update([
                'isactive' => '0',
                'user_update' => $currentUsername,
              ]);
            }
          }
          break;
      }

      \Log::info('🔄 After switch statement, preparing to create activity', [
        'field' => $field,
        'will_create_activity' => ($field !== 'members')
      ]);

      // Record activity for ALL card members and board admins (including the updater)
      // Filtering of own actions happens in display layer
      if ($field !== 'members') {
        \Log::info('✅ Entering activity creation block');
        
        $boardId = $card->list->board_id;
        
        // Get all card members
        $cardMembers = $card->users()->pluck('user_id');
        
        // Get all board admins
        $boardAdmins = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->pluck('user_id');

        // Combine card members and board admins, get unique user IDs to notify
        $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

        // Generate description based on field type with bold formatting
        $userName = '<strong>' . trim($user->firstname . ' ' . $user->lastname) . '</strong>';
        $description = '';
        switch ($field) {
          case 'title':
            $description = $userName . ' changed card title from <strong>"' . htmlspecialchars($oldValue) . '"</strong> to <strong>"' . htmlspecialchars($value) . '"</strong>';
            break;
          case 'description':
            $description = $userName . ' updated card description';
            break;
          case 'due_date':
            if ($value) {
              $description = $userName . ' set due date for card <strong>"' . htmlspecialchars($card->title) . '"</strong> to <strong>' . date('M d, Y', strtotime($value)) . '</strong>';
            } else {
              $description = $userName . ' removed due date from card <strong>"' . htmlspecialchars($card->title) . '"</strong>';
            }
            break;
          case 'custom_fields':
            $description = $userName . ' updated custom fields on card <strong>"' . htmlspecialchars($card->title) . '"</strong>';
            break;
          case 'attachments':
            // Note: attachments are handled separately in the uploadAttachment method
            // This case shouldn't normally be reached, but keeping it for completeness
            $description = $userName . ' updated attachments on card <strong>"' . htmlspecialchars($card->title) . '"</strong>';
            break;
          default:
            $description = $userName . ' updated card <strong>"' . htmlspecialchars($card->title) . '"</strong> (' . $field . ')';
            break;
        }

        // Skip creating activity if value hasn't actually changed
        $shouldCreateActivity = true;
        
        if ($oldValue === $value) {
          \Log::info('⏭️ Skipping activity - value unchanged', [
            'card_id' => $card->id,
            'field' => $field,
            'value' => $value
          ]);
          $shouldCreateActivity = false;
        }

        // Check for duplicate activities (same card, field, user within last 30 seconds)
        if ($shouldCreateActivity) {
          $recentActivity = Activity::where('card_id', $card->id)
            ->where('action', 'card_updated')
            ->where('user_create', $currentUsername)
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.field')) = ?", [$field])
            ->where('created_at', '>=', now()->subSeconds(30))
            ->first();

          if ($recentActivity) {
            \Log::info('⏭️ Skipping duplicate activity', [
              'card_id' => $card->id,
              'field' => $field,
              'recent_activity_id' => $recentActivity->id,
              'recent_created_at' => $recentActivity->created_at
            ]);
            $shouldCreateActivity = false;
          }
        }

        // Only create activity if value changed and no recent duplicate
        if ($shouldCreateActivity) {
          $newActivity = Activity::create([
            'user_id' => null, // Global activity, not user-specific
            'board_id' => $boardId,
            'card_id' => $card->id,
            'action' => 'card_updated',
            'description' => $description,
            'data' => json_encode([
              'field' => $field,
              'old_value' => $oldValue,
              'new_value' => $value
            ]),
            'is_read' => false,
            'isactive' => '1',
            'user_create' => $currentUsername,
            'user_update' => '',
          ]);

          // DEBUG LOG: Log detailed activity creation
          \Log::info('✅ Activity Created Successfully', [
            'activity_id' => $newActivity->id,
            'card_id' => $card->id,
            'board_id' => $boardId,
            'action' => 'card_updated',
            'field' => $field,
            'description' => $description,
            'old_value' => $oldValue,
            'new_value' => $value,
            'user_create' => $currentUsername,
            'user_id' => null,
            'isactive' => '1',
            'created_at' => $newActivity->created_at
          ]);
        }
        
        // Note: We don't send email notifications for card updates (title, description, due_date)
        // Only send notifications for more important events like member_added, card_moved, etc.
      }

      // Reload card with fresh activities to return to frontend
      $card->refresh();
      $activities = $card->activities()
        ->where('isactive', '1')
        ->where(function ($q) use ($userId) {
          // Show global activities (user_id = null) OR user-specific activities
          $q->whereNull('user_id')
            ->orWhere('user_id', $userId);
        })
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($activity) {
          // Get actor user info
          $actor = $activity->user_create ? User::where('username', $activity->user_create)->first() : null;
          
          return [
            'id' => $activity->id,
            'action' => $activity->action,
            'description' => $activity->description,
            'data' => is_string($activity->data) ? json_decode($activity->data, true) : $activity->data,
            'created_at' => $activity->created_at,
            'user_create' => $activity->user_create,
            'user' => $actor ? [
              'id' => $actor->id,
              'name' => trim($actor->firstname . ' ' . $actor->lastname),
              'email' => $actor->email,
              'image' => $actor->image ? asset('storage/' . $actor->image) : asset('assets/img/team-2.jpg')
            ] : null
          ];
        });

      \Log::info('📤 Returning response with activities', [
        'activities_count' => $activities->count()
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Card updated successfully',
        'field' => $field,
        'value' => $value,
        'activities' => $activities, // Return fresh activities
      ]);
    } catch (\Exception $e) {
      \Log::error('❌ Exception in updateCard()', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
      ]);
      
      return response()->json([
        'success' => false,
        'message' => 'Error updating card: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Create a new custom field
   */
  public function storeCustomField(Request $request)
  {

    try {
      // Validate the request
      $validated = $request->validate([
        'card_id' => 'required|exists:cards,id',
        'name' => 'required|string|max:255',
        'type' => 'required|in:text,number,date',
        'value' => 'nullable|string',
        'skip_notification' => 'nullable|boolean' // Allow skipping notification during card creation
      ]);

      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Check if user has access to this card
      $card = Card::whereHas('list.board.users', function ($query) use ($currentUsername) {
        $query->where('username', $currentUsername)
          ->where('board_user.isactive', '1');
      })->findOrFail($validated['card_id']);

      // Create the custom field
      $customField = new CustomField();
      $customField->card_id = $validated['card_id'];
      $customField->name = $validated['name'];
      $customField->type = $validated['type'];
      $customField->value = $validated['value'] ?? '';
      $customField->isactive = '1';
      $customField->user_create = $currentUsername;
      $customField->user_update = $currentUsername;
      $customField->save();

      // Only send notifications if not skipped (skip during card creation to avoid duplicates)
      $skipNotification = $validated['skip_notification'] ?? false;
      
      if (!$skipNotification) {
        // Record activity for ALL card members and board admins (including the creator)
        // Filtering of own actions happens in display layer
        $boardId = $card->list->board_id;
        
        // Get all card members
        $cardMembers = $card->users()->pluck('user_id');
        
        // Get all board admins
        $boardAdmins = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->pluck('user_id');

        // Combine card members and board admins, get unique user IDs to notify
        $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

        foreach ($usersToNotify as $memberId) {
          NotificationsController::createNotification(
            $memberId,
            'card_updated',
            'added custom field "' . $validated['name'] . '" to card "' . $card->title . '"',
            $boardId,
            $card->id,
            [
              'field' => 'custom_fields',
              'field_name' => $validated['name'],
              'field_type' => $validated['type']
            ]
          );
        }
      }

      return response()->json([
        'success' => true,
        'message' => 'Custom field added successfully',
        'custom_field' => [
          'id' => $customField->id,
          'name' => $customField->name,
          'type' => $customField->type,
          'value' => $customField->value,
          'created_at' => $customField->created_at->format('Y-m-d H:i')
        ]
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation error: ' . implode(', ', $e->validator->errors()->all())
      ], 422);
    } catch (\Exception $e) {
      Log::error('Error creating custom field: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error adding custom field: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update an existing custom field
   */
  public function updateCustomField(Request $request, $fieldId)
  {
    try {
      // Validate the request
      $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'type' => 'sometimes|in:text,number,date',
        'value' => 'nullable|string'
      ]);

      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Find the custom field and check access
      $customField = CustomField::whereHas('card.list.board.users', function ($query) use ($currentUsername) {
        $query->where('username', $currentUsername)
          ->where('board_user.isactive', '1');
      })->findOrFail($fieldId);

      // Get card and board info
      $card = Card::with('list.board')->findOrFail($customField->card_id);
      $boardId = $card->list->board_id;
      $oldFieldName = $customField->name;

      // Update fields
      if (isset($validated['name'])) {
        $customField->name = $validated['name'];
      }
      if (isset($validated['type'])) {
        $customField->type = $validated['type'];
        // Reset value if type changed
        $customField->value = '';
      }
      if (isset($validated['value'])) {
        $customField->value = $validated['value'];
      }

      $customField->user_update = $currentUsername;
      $customField->save();

      // Record activity for ALL card members and board admins (including the updater)
      // Filtering of own actions happens in display layer
      // Get all card members
      $cardMembers = $card->users()->pluck('user_id');
      
      // Get all board admins
      $boardAdmins = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('role_in_board', 'admin')
        ->where('isactive', '1')
        ->pluck('user_id');

      // Combine card members and board admins, get unique user IDs to notify
      $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_updated',
          'updated custom field "' . $oldFieldName . '" on card "' . $card->title . '"',
          $boardId,
          $card->id,
          [
            'field' => 'custom_fields',
            'field_name' => $customField->name,
            'action' => 'updated'
          ]
        );
      }

      return response()->json([
        'success' => true,
        'message' => 'Custom field updated successfully',
        'custom_field' => [
          'id' => $customField->id,
          'name' => $customField->name,
          'type' => $customField->type,
          'value' => $customField->value,
          'created_at' => $customField->created_at->format('Y-m-d H:i')
        ]
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation error: ' . implode(', ', $e->validator->errors()->all())
      ], 422);
    } catch (\Exception $e) {
      Log::error('Error updating custom field: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error updating custom field: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete (soft delete) a custom field
   */
  public function deleteCustomField(Request $request, $fieldId)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Find the custom field and check access
      $customField = CustomField::whereHas('card.list.board.users', function ($query) use ($currentUsername) {
        $query->where('username', $currentUsername)
          ->where('board_user.isactive', '1');
      })->findOrFail($fieldId);

      // Get card and board info before deletion
      $card = Card::with('list.board')->findOrFail($customField->card_id);
      $fieldName = $customField->name;
      $boardId = $card->list->board_id;

      // Soft delete by setting isactive to 0
      $customField->isactive = '0';
      $customField->user_update = $currentUsername;
      $customField->save();

      // Record activity for ALL card members and board admins (including the remover)
      // Filtering of own actions happens in display layer
      // Get all card members
      $cardMembers = $card->users()->pluck('user_id');
      
      // Get all board admins
      $boardAdmins = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('role_in_board', 'admin')
        ->where('isactive', '1')
        ->pluck('user_id');

      // Combine card members and board admins, get unique user IDs to notify
      $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_updated',
          'removed custom field "' . $fieldName . '" from card "' . $card->title . '"',
          $boardId,
          $card->id,
          [
            'field' => 'custom_fields',
            'field_name' => $fieldName,
            'action' => 'removed'
          ]
        );
      }

      return response()->json([
        'success' => true,
        'message' => 'Custom field removed successfully'
      ]);
    } catch (\Exception $e) {
      Log::error('Error deleting custom field: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error removing custom field: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Set reminder for a card
   */
  public function setCardReminder(Request $request, $id)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'reminder' => 'required|string|in:None,1 day before,2 days before,3 days before,1 week before',
      ]);

      // Find the card and check access through board membership
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($id);

      $reminderValue = $request->get('reminder');
      
      // Update card reminder
      $card->update([
        'reminder' => $reminderValue === 'None' ? null : $reminderValue,
        'reminder_sent' => false, // Reset reminder_sent flag when reminder is changed
        'user_update' => $currentUsername,
      ]);

      // Create activity notification for all card members
      $boardId = $card->list->board_id;
      $cardMembers = $card->users()->pluck('user_id');

      foreach ($cardMembers as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_updated',
          ($reminderValue === 'None' ? 'removed reminder from' : 'set reminder to "' . $reminderValue . '" for') . ' card "' . $card->title . '"',
          $boardId,
          $card->id,
          [
            'field' => 'reminder',
            'value' => $reminderValue,
            'action' => $reminderValue === 'None' ? 'removed' : 'set'
          ]
        );
      }

      return response()->json([
        'success' => true,
        'message' => $reminderValue === 'None' ? 'Reminder removed successfully' : 'Reminder set successfully',
        'reminder' => $reminderValue === 'None' ? null : $reminderValue,
      ]);
    } catch (\Exception $e) {
      \Log::error('Error setting card reminder: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error setting reminder: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Get comments for a card
   */
  public function getComments(Request $request)
  {
    try {
      $cardId = $request->get('card_id');
      
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Verify user has access to this card
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($cardId);

      // Get comments with user info and replies
      $comments = Comment::where('card_id', $cardId)
        ->where('isactive', '1')
        ->with(['user', 'replies.user', 'reactions.user'])
        ->orderBy('created_at', 'desc')
        ->get();

      return response()->json([
        'success' => true,
        'comments' => $comments
      ]);
    } catch (\Exception $e) {
      \Log::error('Error getting comments: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error getting comments: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Create a new comment
   */
  public function createComment(Request $request)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'card_id' => 'required|integer|exists:cards,id',
      ]);

      $cardId = $request->get('card_id');
      // Accept both 'content' and 'comment_content' for backward compatibility
      $content = $request->get('content') ?: $request->get('comment_content');
      
      if (!$content) {
        return response()->json([
          'success' => false,
          'message' => 'The content field is required'
        ], 422);
      }

      // Verify user has access to this card
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($cardId);

      // Get original message data if this is a reply
      $originalMessage = $request->get('original_message');
      
      // Create comment
      $comment = Comment::create([
        'card_id' => $cardId,
        'user_id' => $userId,
        'content' => $content,
        'original_message' => $originalMessage ? json_encode($originalMessage) : null,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Load user relationship
      $comment->load('user');

      // Format user data with full image URL
      $commentData = $comment->toArray();
      if ($comment->user) {
        $commentData['user'] = [
          'id' => $comment->user->id,
          'username' => $comment->user->username,
          'name' => $comment->user->name, // This uses the accessor
          'firstname' => $comment->user->firstname,
          'lastname' => $comment->user->lastname,
          'image' => $comment->user->image ? asset('storage/' . $comment->user->image) : null,
        ];
      }

      // Create activity notification for all card members and board admins
      $boardId = $card->list->board_id;
      
      // Get all card members
      $cardMembers = $card->users()->pluck('user_id');
      
      // Get all board admins
      $boardAdmins = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('role_in_board', 'admin')
        ->where('isactive', '1')
        ->pluck('user_id');

      // Combine and get unique user IDs to notify
      $usersToNotify = $boardAdmins->merge($cardMembers)->unique();

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'comment_added',
          'added a comment on card "' . $card->title . '"',
          $boardId,
          $card->id,
          [
            'comment_id' => $comment->id,
            'comment_preview' => substr($content, 0, 100)
          ]
        );
      }

      // Get total comments count for this card
      $commentsCount = Comment::where('card_id', $cardId)
        ->where('isactive', '1')
        ->count();

      return response()->json([
        'success' => true,
        'message' => 'Comment added successfully',
        'comment' => $commentData,
        'comments_count' => $commentsCount
      ]);
    } catch (\Exception $e) {
      \Log::error('Error creating comment: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error adding comment: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update a comment
   */
  public function updateComment(Request $request, $id)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'content' => 'required|string',
      ]);

      $content = $request->get('content');

      // Find comment and verify ownership
      $comment = Comment::where('id', $id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->firstOrFail();

      // Update comment
      $comment->update([
        'content' => $content,
        'user_update' => $currentUsername,
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Comment updated successfully',
        'comment' => $comment
      ]);
    } catch (\Exception $e) {
      \Log::error('Error updating comment: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error updating comment: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete a comment (soft delete)
   */
  public function deleteComment(Request $request, $id)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Find comment and verify ownership
      $comment = Comment::where('id', $id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->firstOrFail();

      // Get card_id before deleting
      $cardId = $comment->card_id;
      
      // Soft delete comment
      $comment->update([
        'isactive' => '0',
        'user_update' => $currentUsername,
      ]);

      // Get updated comments count
      $commentsCount = Comment::where('card_id', $cardId)
        ->where('isactive', '1')
        ->count();

      return response()->json([
        'success' => true,
        'message' => 'Comment deleted successfully',
        'comments_count' => $commentsCount
      ]);
    } catch (\Exception $e) {
      \Log::error('Error deleting comment: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error deleting comment: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Create a reply to a comment
   */
  public function createReply(Request $request)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'parent_comment_id' => 'required|integer|exists:comments,id',
        'content' => 'required|string',
        'reply_to_reply_id' => 'nullable|integer|exists:comment_replies,id',
      ]);

      $parentCommentId = $request->get('parent_comment_id');
      $content = $request->get('content');
      $replyToReplyId = $request->get('reply_to_reply_id');

      // Verify parent comment exists and user has access
      $parentComment = Comment::where('id', $parentCommentId)
        ->where('isactive', '1')
        ->with('card.list.board')
        ->firstOrFail();

      // Verify user has access to the board
      $boardId = $parentComment->card->list->board_id;
      $hasAccess = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->exists();

      if (!$hasAccess) {
        return response()->json([
          'success' => false,
          'message' => 'You do not have access to this board'
        ], 403);
      }

      // Create reply
      $reply = CommentReply::create([
        'parent_comment_id' => $parentCommentId,
        'reply_to_reply_id' => $replyToReplyId,
        'user_id' => $userId,
        'content' => $content,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Load user relationship
      $reply->load('user');

      return response()->json([
        'success' => true,
        'message' => 'Reply added successfully',
        'reply' => $reply
      ]);
    } catch (\Exception $e) {
      \Log::error('Error creating reply: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error adding reply: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update a reply
   */
  public function updateReply(Request $request, $id)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'content' => 'required|string',
      ]);

      $content = $request->get('content');

      // Find reply and verify ownership
      $reply = CommentReply::where('id', $id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->firstOrFail();

      // Update reply
      $reply->update([
        'content' => $content,
        'user_update' => $currentUsername,
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Reply updated successfully',
        'reply' => $reply
      ]);
    } catch (\Exception $e) {
      \Log::error('Error updating reply: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error updating reply: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete a reply (soft delete)
   */
  public function deleteReply(Request $request, $id)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Find reply and verify ownership
      $reply = CommentReply::where('id', $id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->firstOrFail();

      // Soft delete reply
      $reply->update([
        'isactive' => '0',
        'user_update' => $currentUsername,
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Reply deleted successfully'
      ]);
    } catch (\Exception $e) {
      \Log::error('Error deleting reply: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error deleting reply: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Add or toggle reaction to a comment
   */
  public function addReaction(Request $request)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'comment_id' => 'required|integer|exists:comments,id',
        'emoji' => 'required|string|max:10',
      ]);

      $commentId = $request->get('comment_id');
      $emoji = $request->get('emoji');

      // Verify comment exists
      $comment = Comment::where('id', $commentId)
        ->where('isactive', '1')
        ->firstOrFail();

      // Check if user already reacted with this emoji
      $existingReaction = CommentReaction::where('comment_id', $commentId)
        ->where('user_id', $userId)
        ->where('emoji', $emoji)
        ->first();

      if ($existingReaction) {
        // Toggle off - delete the reaction
        $existingReaction->delete();
        
        return response()->json([
          'success' => true,
          'message' => 'Reaction removed',
          'action' => 'removed'
        ]);
      } else {
        // Add new reaction
        $reaction = CommentReaction::create([
          'comment_id' => $commentId,
          'user_id' => $userId,
          'emoji' => $emoji,
          'user_create' => $currentUsername,
          'user_update' => $currentUsername,
        ]);

        return response()->json([
          'success' => true,
          'message' => 'Reaction added',
          'action' => 'added',
          'reaction' => $reaction
        ]);
      }
    } catch (\Exception $e) {
      \Log::error('Error adding reaction: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error adding reaction: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Move a card to a different list or position
   */
  public function moveCard(Request $request, $data)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'card_id' => 'required|integer|exists:cards,id',
        'list_id' => 'required|integer|exists:lists,id',
        'position' => 'required|integer|min:0',
      ]);

      $cardId = $request->get('card_id');
      $newListId = $request->get('list_id');
      $newPosition = $request->get('position');

      // Find the card and ensure user has access
      $card = Card::whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($cardId);

      // Get old list info before update
      $oldListId = $card->list_id;
      $oldList = $card->list;
      
      // Verify new list exists and user has access
      $newList = BoardList::whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($newListId);

      // Update card list and position
      $card->update([
        'list_id' => $newListId,
        'position' => $newPosition,
        'user_update' => $currentUsername,
      ]);

      // Create notification ONLY if card moved to different list
      if ($oldListId != $newListId) {
        $boardId = $newList->board_id;
        
        // Get all card members
        $cardMembers = $card->users()->pluck('user_id');
        
        // Get all board admins
        $boardAdmins = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->pluck('user_id');

        // Combine card members and board admins, get unique user IDs to notify
        $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

        foreach ($usersToNotify as $memberId) {
          NotificationsController::createNotification(
            $memberId,
            'card_moved',
            'moved card "' . $card->title . '" from "' . $oldList->title . '" to "' . $newList->title . '"',
            $boardId,
            $card->id,
            [
              'from_list' => $oldList->title,
              'to_list' => $newList->title,
              'from_list_id' => $oldListId,
              'to_list_id' => $newListId,
            ]
          );
        }
      }

      return response()->json([
        'success' => true,
        'message' => 'Card position updated successfully',
        'card' => [
          'id' => $card->id,
          'list_id' => $card->list_id,
          'position' => $card->position,
        ],
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error moving card: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Move a list to a different board or position
   */
  public function moveList(Request $request, $data)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate input
      $request->validate([
        'list_id' => 'required|integer|exists:lists,id',
        'board_id' => 'required|integer|exists:boards,id',
        'position' => 'required|integer|min:0',
      ]);

      $listId = $request->get('list_id');
      $newBoardId = $request->get('board_id');
      $newPosition = $request->get('position');

      // Find the list and ensure user has access
      $list = BoardList::whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1')
          ->where('board_user.role_in_board', 'admin'); // Only admins can move lists
      })->findOrFail($listId);

      // Get old board info
      $oldBoardId = $list->board_id;
      $oldBoard = $list->board;

      // Verify new board exists and user is admin
      $newBoard = Board::whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1')
          ->where('board_user.role_in_board', 'admin');
      })->findOrFail($newBoardId);

      // Update list board and position
      $list->update([
        'board_id' => $newBoardId,
        'position' => $newPosition,
        'user_update' => $currentUsername,
      ]);

      // Create notification ONLY if list moved to different board
      if ($oldBoardId != $newBoardId) {
        // Notify members of the old board
        $oldBoardMembers = User::whereHas('boards', function ($query) use ($oldBoardId) {
          $query->where('board_id', $oldBoardId)
            ->where('board_user.isactive', '1');
        })->where('id', '!=', $userId)->get();

        foreach ($oldBoardMembers as $member) {
          NotificationsController::createNotification(
            $member->id,
            'list_moved',
            'moved list "' . $list->title . '" from "' . $oldBoard->title . '" to "' . $newBoard->title . '"',
            $oldBoardId,
            null,
            [
              'list_id' => $list->id,
              'list_title' => $list->title,
              'from_board' => $oldBoard->title,
              'to_board' => $newBoard->title,
              'new_board_id' => $newBoardId,
            ]
          );
        }

        // Notify members of the new board
        $newBoardMembers = User::whereHas('boards', function ($query) use ($newBoardId) {
          $query->where('board_id', $newBoardId)
            ->where('board_user.isactive', '1');
        })->where('id', '!=', $userId)->get();

        foreach ($newBoardMembers as $member) {
          NotificationsController::createNotification(
            $member->id,
            'list_added',
            'moved list "' . $list->title . '" to this board from "' . $oldBoard->title . '"',
            $newBoardId,
            null,
            [
              'list_id' => $list->id,
              'list_title' => $list->title,
              'from_board' => $oldBoard->title,
            ]
          );
        }
      }

      return response()->json([
        'success' => true,
        'message' => 'List moved successfully',
        'list' => [
          'id' => $list->id,
          'board_id' => $list->board_id,
          'position' => $list->position,
        ],
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error moving list: ' . $e->getMessage(),
      ], 500);
    }
  }
}
