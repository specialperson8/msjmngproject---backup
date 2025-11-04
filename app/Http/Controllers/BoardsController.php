<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Support\Facades\DB;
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

    // Handle AJAX request for updating a comment
    if (request()->ajax() && request()->has('update_comment_id')) {
      return $this->updateComment(request());
    }

    // Handle AJAX request for deleting a comment
    if (request()->ajax() && request()->has('delete_comment_id')) {
      return $this->deleteComment(request());
    }

    // Handle AJAX request for updating a reply
    if (request()->ajax() && request()->has('update_reply_id')) {
      return $this->updateReply(request());
    }

    // Handle AJAX request for deleting a reply
    if (request()->ajax() && request()->has('delete_reply_id')) {
      return $this->deleteReply(request());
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
   * Update card details (title, description, due_date, etc.)
   */
  private function updateCard(Request $request, $data)
  {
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

      // Log request data
      Log::info('UpdateCard request received', [
        'card_id' => $request->get('card_id'),
        'field' => $request->get('field'),
        'value_length' => strlen($request->get('value', '')),
        'user_id' => $userId
      ]);

      // Validate input
      $request->validate([
        'card_id' => 'required|integer|exists:cards,id',
        'field' => 'required|string|in:title,description,due_date,priority,attachments',
        'value' => 'nullable',
      ]);

      $cardId = $request->get('card_id');
      $field = $request->get('field');
      $value = $request->get('value');

      // Get the card with its relationships
      $card = Card::with(['list.board', 'users'])
        ->where('id', $cardId)
        ->where('isactive', '1')
        ->first();

      if (!$card) {
        return response()->json([
          'success' => false,
          'message' => 'Card not found'
        ], 404);
      }

      // Check if user has access to this board
      $boardId = $card->list->board->id;
      $hasAccess = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->exists();

      if (!$hasAccess) {
        return response()->json([
          'success' => false,
          'message' => 'Access denied to this board'
        ], 403);
      }

      // Store old value for activity log
      $oldValue = $card->$field;

      // Update the card field
      $card->$field = $value;
      $card->user_update = $currentUsername;
      $card->save();

      // Create activity log
      $activityDescription = '';
      switch ($field) {
        case 'title':
          $activityDescription = "updated card title from \"$oldValue\" to \"$value\"";
          break;
        case 'description':
          $activityDescription = "updated card description";
          break;
        case 'due_date':
          $activityDescription = "updated due date to " . ($value ? date('d M Y', strtotime($value)) : 'none');
          break;
        case 'priority':
          $activityDescription = "updated priority to $value";
          break;
        case 'attachments':
          $activityDescription = "updated attachments";
          break;
      }

      // Create activity
      Activity::create([
        'card_id' => $cardId,
        'user_id' => $userId,
        'description' => $activityDescription,
        'user_create' => $currentUsername,
      ]);

      // Get card members for notifications (exclude current user)
      $cardMembers = $card->users()->where('user_id', '!=', $userId)->pluck('user_id');

      // Get board admins (exclude current user)
      $boardAdmins = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('role_in_board', 'admin')
        ->where('user_id', '!=', $userId)
        ->where('isactive', '1')
        ->pluck('user_id');

      // Combine and get unique user IDs
      $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

      // Send notifications
      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_updated',
          "updated $field on card \"" . $card->title . "\"",
          $boardId,
          $card->id
        );
      }

      return response()->json([
        'success' => true,
        'message' => 'Card updated successfully',
        'card' => [
          'id' => $card->id,
          'title' => $card->title,
          'description' => $card->description,
          'due_date' => $card->due_date,
          'priority' => $card->priority,
        ]
      ]);
    } catch (\Exception $e) {
      Log::error("Error updating card: " . $e->getMessage());
      Log::error("Stack trace: " . $e->getTraceAsString());
      return response()->json([
        'success' => false,
        'message' => 'Error updating card: ' . $e->getMessage()
      ], 500);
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
          ->where('user_id', $userId) // Show ALL activities for current user (including own actions)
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
          ->groupBy(function ($activity) {
            // Group by action + description + created_at + user_create to eliminate duplicate notifications
            // This ensures we only show one activity per unique action, not one per recipient
            return $activity->action . '|' . $activity->description . '|' . $activity->created_at->timestamp . '|' . $activity->user_create;
          })
          ->map(function ($group) {
            // Take the first activity from each group (they're all the same action, just different recipients)
            $activity = $group->first();
            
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
        'custom_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // 10MB max for high quality backgrounds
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

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_created',
          'created card "' . $card->title . '"',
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
   * Create a new comment
   */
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
      'original_message' => 'nullable|array',
      'original_message.author' => 'nullable|string',
      'original_message.content' => 'nullable|string',
      'original_message.type' => 'nullable|string|in:comment,reply',
    ]);

    try {
      $cardId = $request->get('card_id');
      $content = $request->get('comment_content');
      $originalMessage = $request->get('original_message');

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
        'original_message' => $originalMessage,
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

      // Get board ID safely
      $boardId = $card->list && $card->list->board ? $card->list->board->id : null;

      if ($boardId) {
        // Record activity for ALL card members and board admins (including the commenter)
        // Filtering of own actions happens in display layer
        // Exclude mentioned users since they get separate mention notifications
        
        // Get all card members
        $cardMembers = $card->users()->pluck('user_id');
        
        // Get all board admins
        $boardAdmins = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->pluck('user_id');

        // Combine card members and board admins, get unique user IDs to notify (exclude mentioned users)
        $usersToNotify = $cardMembers->merge($boardAdmins)->unique()->diff($mentionedUsers);

        foreach ($usersToNotify as $memberId) {
          NotificationsController::createNotification(
            $memberId,
            'comment_added',
            'commented on card "' . $card->title . '"',
            $boardId,
            $card->id
          );
        }
      } else {
        Log::warning("Cannot create notifications - board ID not found for card: $cardId");
      }

      // Get updated comments count for this card
      $commentsCount = Comment::where('card_id', $cardId)
        ->where('isactive', '1')
        ->count();

      return response()->json([
        'success' => true,
        'message' => 'Comment added successfully',
        'comments_count' => $commentsCount,
        'comment' => [
          'id' => $comment->id,
          'content' => NotificationsController::formatMentionsInContent($comment->content),
          'raw_content' => $comment->content,
          'original_message' => $comment->original_message,
          'created_at' => $comment->created_at,
          'mentioned_users' => $mentionedUsers,
          'user' => [
            'id' => $comment->user ? $comment->user->id : $userId,
            'username' => $comment->user ? $comment->user->username : $currentUsername,
            'name' => $comment->user ? ($comment->user->firstname . ' ' . $comment->user->lastname) : $currentUsername,
            'image' => $comment->user && $comment->user->image ? asset('storage/' . $comment->user->image) : asset('assets/img/team-2.jpg')
          ],
          'user_create' => $currentUsername,
          'created_date' => $comment->created_at->format('Y-m-d H:i:s')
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
   * Remove a reaction from a comment
   */
  public function removeReaction(Request $request)
  {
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

    // Validate input
    $request->validate([
      'comment_id' => 'required|integer|exists:comments,id',
      'emoji' => 'required|string|max:10',
    ]);

    try {
      $commentId = $request->get('comment_id');
      $emoji = $request->get('emoji');

      // Get the comment with its card and board
      $comment = Comment::with(['card.list.board'])
        ->where('id', $commentId)
        ->where('isactive', '1')
        ->first();

      if (!$comment) {
        return response()->json([
          'success' => false,
          'message' => 'Comment not found'
        ], 404);
      }

      $boardId = $comment->card->list->board->id;

      // Verify user has access to this board
      $hasAccess = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->exists();

      if (!$hasAccess) {
        return response()->json([
          'success' => false,
          'message' => 'Access denied to this board'
        ], 403);
      }

      // Find and delete the reaction
      $reaction = CommentReaction::where('comment_id', $commentId)
        ->where('user_id', $userId)
        ->where('emoji', $emoji)
        ->first();

      if (!$reaction) {
        return response()->json([
          'success' => false,
          'message' => 'Reaction not found'
        ], 404);
      }

      $reaction->delete();

      // Get updated reaction data with user information
      $reactionData = CommentReaction::where('comment_id', $commentId)
        ->with('user')
        ->get()
        ->groupBy('emoji')
        ->map(function ($reactions, $emoji) use ($userId) {
          return [
            'count' => $reactions->count(),
            'user_reacted' => $reactions->contains('user_id', $userId),
            'users' => $reactions->map(function ($reaction) {
              return [
                'id' => $reaction->user->id,
                'name' => trim($reaction->user->firstname . ' ' . $reaction->user->lastname)
              ];
            })->toArray()
          ];
        })
        ->toArray();

      return response()->json([
        'success' => true,
        'message' => 'Reaction removed successfully',
        'reaction_data' => $reactionData
      ]);
    } catch (\Exception $e) {
      Log::error("Error removing reaction: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error removing reaction: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update a comment
   */
  public function updateComment(Request $request)
  {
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

    // Validate input
    $request->validate([
      'update_comment_id' => 'required|integer|exists:comments,id',
      'updated_content' => 'required|string|max:1000',
    ]);

    try {
      $commentId = $request->get('update_comment_id');
      $content = $request->get('updated_content');

      // Get the comment with its card and board
      $comment = Comment::with(['card.list.board'])
        ->where('id', $commentId)
        ->where('isactive', '1')
        ->first();

      if (!$comment) {
        return response()->json([
          'success' => false,
          'message' => 'Comment not found'
        ], 404);
      }

      // Check if user is the comment owner
      if ($comment->user_id != $userId) {
        // Check if user is board admin
        $boardId = $comment->card->list->board->id;
        $isAdmin = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('user_id', $userId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->exists();

        if (!$isAdmin) {
          return response()->json([
            'success' => false,
            'message' => 'You do not have permission to edit this comment'
          ], 403);
        }
      }

      // Update the comment
      $comment->content = $content;
      $comment->user_update = $currentUsername;
      $comment->save();

      return response()->json([
        'success' => true,
        'message' => 'Comment updated successfully',
        'comment' => [
          'id' => $comment->id,
          'content' => NotificationsController::formatMentionsInContent($comment->content),
          'raw_content' => $comment->content,
          'updated_at' => $comment->updated_at,
        ]
      ]);
    } catch (\Exception $e) {
      Log::error("Error updating comment: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error updating comment: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete a comment (soft delete)
   */
  public function deleteComment(Request $request)
  {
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

    // Validate input
    $request->validate([
      'delete_comment_id' => 'required|integer|exists:comments,id',
    ]);

    try {
      $commentId = $request->get('delete_comment_id');

      // Get the comment with its card and board
      $comment = Comment::with(['card.list.board'])
        ->where('id', $commentId)
        ->where('isactive', '1')
        ->first();

      if (!$comment) {
        return response()->json([
          'success' => false,
          'message' => 'Comment not found'
        ], 404);
      }

      // Check if user is the comment owner
      if ($comment->user_id != $userId) {
        // Check if user is board admin
        $boardId = $comment->card->list->board->id;
        $isAdmin = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('user_id', $userId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->exists();

        if (!$isAdmin) {
          return response()->json([
            'success' => false,
            'message' => 'You do not have permission to delete this comment'
          ], 403);
        }
      }

      // Soft delete the comment
      $comment->isactive = '0';
      $comment->user_update = $currentUsername;
      $comment->save();

      // Also soft delete all replies to this comment
      CommentReply::where('parent_comment_id', $commentId)
        ->update([
          'isactive' => '0',
          'user_update' => $currentUsername
        ]);

      return response()->json([
        'success' => true,
        'message' => 'Comment deleted successfully'
      ]);
    } catch (\Exception $e) {
      Log::error("Error deleting comment: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error deleting comment: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update a reply
   */
  public function updateReply(Request $request)
  {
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

    // Validate input
    $request->validate([
      'update_reply_id' => 'required|integer|exists:comment_replies,id',
      'updated_reply_content' => 'required|string|max:1000',
    ]);

    try {
      $replyId = $request->get('update_reply_id');
      $content = $request->get('updated_reply_content');

      // Get the reply with its parent comment and board
      $reply = CommentReply::with(['parentComment.card.list.board'])
        ->where('id', $replyId)
        ->where('isactive', '1')
        ->first();

      if (!$reply) {
        return response()->json([
          'success' => false,
          'message' => 'Reply not found'
        ], 404);
      }

      // Check if user is the reply owner
      if ($reply->user_id != $userId) {
        // Check if user is board admin
        $boardId = $reply->parentComment->card->list->board->id;
        $isAdmin = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('user_id', $userId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->exists();

        if (!$isAdmin) {
          return response()->json([
            'success' => false,
            'message' => 'You do not have permission to edit this reply'
          ], 403);
        }
      }

      // Update the reply
      $reply->content = $content;
      $reply->user_update = $currentUsername;
      $reply->save();

      return response()->json([
        'success' => true,
        'message' => 'Reply updated successfully',
        'reply' => [
          'id' => $reply->id,
          'content' => $reply->content,
          'updated_at' => $reply->updated_at,
        ]
      ]);
    } catch (\Exception $e) {
      Log::error("Error updating reply: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error updating reply: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete a reply (soft delete)
   */
  public function deleteReply(Request $request)
  {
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

    // Validate input
    $request->validate([
      'delete_reply_id' => 'required|integer|exists:comment_replies,id',
    ]);

    try {
      $replyId = $request->get('delete_reply_id');

      // Get the reply with its parent comment and board
      $reply = CommentReply::with(['parentComment.card.list.board'])
        ->where('id', $replyId)
        ->where('isactive', '1')
        ->first();

      if (!$reply) {
        return response()->json([
          'success' => false,
          'message' => 'Reply not found'
        ], 404);
      }

      // Check if user is the reply owner
      if ($reply->user_id != $userId) {
        // Check if user is board admin
        $boardId = $reply->parentComment->card->list->board->id;
        $isAdmin = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('user_id', $userId)
          ->where('role_in_board', 'admin')
          ->where('isactive', '1')
          ->exists();

        if (!$isAdmin) {
          return response()->json([
            'success' => false,
            'message' => 'You do not have permission to delete this reply'
          ], 403);
        }
      }

      // Soft delete the reply
      $reply->isactive = '0';
      $reply->user_update = $currentUsername;
      $reply->save();

      // Also soft delete all nested replies (child replies)
      CommentReply::where('reply_to_reply_id', $replyId)
        ->update([
          'isactive' => '0',
          'user_update' => $currentUsername
        ]);

      return response()->json([
        'success' => true,
        'message' => 'Reply deleted successfully'
      ]);
    } catch (\Exception $e) {
      Log::error("Error deleting reply: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error deleting reply: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Recursively map child replies with their nested replies
   */
  private function mapChildReplies($childReplies)
  {
    return $childReplies->map(function ($childReply) {
      return [
        'id' => $childReply->id,
        'content' => $childReply->content,
        'created_at' => $childReply->created_at,
        'user' => $childReply->user ? [
          'id' => $childReply->user->id,
          'name' => trim($childReply->user->firstname . ' ' . $childReply->user->lastname),
          'image' => $childReply->user->image ? asset('storage/' . $childReply->user->image) : asset('assets/img/team-2.jpg')
        ] : null,
        'child_replies' => $this->mapChildReplies($childReply->childReplies)
      ];
    });
  }

  /**
   * Manage board members (add, remove, set role)
   */
  public function manageBoardMember(Request $request)
  {
    try {
      $action = $request->input('action'); // 'add', 'remove', 'set_role'
      $boardId = $request->input('board_id');
      $userId = $request->input('user_id');
      $role = $request->input('role', 'member'); // default role is 'member'
      
      // Normalize role to match enum values
      $role = strtolower($role); // Convert to lowercase to match enum values
      
      // Validate role
      $validRoles = ['admin', 'member', 'viewer'];
      if (!in_array($role, $validRoles)) {
        $role = 'member'; // Default to member if invalid role provided
      }

      // Validate required fields
      if (!$action || !$boardId || !$userId) {
        return response()->json([
          'success' => false,
          'message' => 'Missing required fields: action, board_id, user_id'
        ], 400);
      }

      // Check if board exists
      $board = Board::find($boardId);
      if (!$board) {
        return response()->json([
          'success' => false,
          'message' => 'Board not found'
        ], 404);
      }

      // Check if user exists
      $user = User::where('id', $userId)->first();
      if (!$user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found'
        ], 404);
      }

      // Get current user
      $currentUser = User::find(session('username'));
      if (!$currentUser) {
        return response()->json([
          'success' => false,
          'message' => 'Unauthorized'
        ], 401);
      }

      // Check if current user has permission to manage board members
      // (owner or admin can manage members)
      $isOwner = $board->user_create === $currentUser->username;
      $userRole = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $currentUser->id)
        ->where('isactive', '1')
        ->value('role_in_board');
      
      $canManage = $isOwner || $userRole === 'admin';
      
      if (!$canManage) {
        return response()->json([
          'success' => false,
          'message' => 'You do not have permission to manage board members'
        ], 403);
      }

      switch ($action) {
        case 'add':
        case 'add_board_member':
          // Check if user is already a member
          $existingMember = DB::table('board_user')
            ->where('board_id', $boardId)
            ->where('user_id', $userId)
            ->where('isactive', '1')
            ->first();

          if ($existingMember) {
            return response()->json([
              'success' => false,
              'message' => 'User is already a member of this board'
            ], 400);
          }

          // Add user to board
          DB::table('board_user')->insert([
            'board_id' => $boardId,
            'user_id' => $userId,
            'role_in_board' => $role,
            'isactive' => '1',
            'created_at' => now(),
            'updated_at' => now()
          ]);

          // Send notification to all board members
          $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
              $query->where('board_id', $boardId)
                  ->where('board_user.isactive', '1');
          })->get();
          
          foreach ($boardMembers as $member) {
              // Different description based on if the member is the newly added user
              if ($member->id == $userId) {
                  // Notification for the newly added user
                  $description = "added you to the board";
              } else {
                  // Notification for existing board members
                  $userName = trim($user->firstname . ' ' . $user->lastname);
                  if (empty($userName)) {
                      $userName = $user->username;
                  }
                  $description = "added \"{$userName}\" to the board";
              }
              
              // Don't send notification to the person who performed the action
              if ($member->id != $currentUser->id) {
                  NotificationsController::createNotification(
                      $member->id,
                      'board_member_added',
                      $description,
                      $boardId
                  );
              }
          }

          return response()->json([
            'success' => true,
            'message' => 'User added to board successfully',
            'user' => [
              'id' => $user->id,
              'name' => trim($user->firstname . ' ' . $user->lastname),
              'email' => $user->email,
              'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg'),
              'role' => $role
            ]
          ]);

        case 'remove':
        case 'remove_board_member':
          // Cannot remove board owner
          if ($board->user_create === $user->username) {
            return response()->json([
              'success' => false,
              'message' => 'Cannot remove board owner'
            ], 400);
          }

          // Get all board members BEFORE removing the user (so we can include the removed user)
          $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
              $query->where('board_id', $boardId)
                  ->where('board_user.isactive', '1');
          })->get();
          
          // Get the removed user info
          $removedUser = User::find($userId);

          // NOW remove user from board
          DB::table('board_user')
            ->where('board_id', $boardId)
            ->where('user_id', $userId)
            ->update(['isactive' => '0', 'updated_at' => now()]);

          // Send notifications to all board members
          foreach ($boardMembers as $member) {
              // Different description based on if the member is the removed user
              if ($member->id == $userId) {
                  // Notification for the removed user - personalized
                  $description = "removed you from the board";
              } else {
                  // Notification for other board members
                  $userName = trim($user->firstname . ' ' . $user->lastname);
                  if (empty($userName)) {
                      $userName = $user->username;
                  }
                  $description = "removed \"{$userName}\" from the board";
              }
              
              // Don't send notification to the person who performed the action
              if ($member->id != $currentUser->id) {
                  NotificationsController::createNotification(
                      $member->id,
                      'board_member_removed',
                      $description,
                      $boardId
                  );
              }
          }

          return response()->json([
            'success' => true,
            'message' => 'User removed from board successfully'
          ]);

        case 'set_role':
        case 'set_board_role':
          // Cannot change role of board owner
          if ($board->user_create === $user->username) {
            return response()->json([
              'success' => false,
              'message' => 'Cannot change role of board owner'
            ], 400);
          }

          // Update user role
          DB::table('board_user')
            ->where('board_id', $boardId)
            ->where('user_id', $userId)
            ->where('isactive', '1')
            ->update(['role_in_board' => $role, 'updated_at' => now()]);

          // Send notification to all board members
          $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
              $query->where('board_id', $boardId)
                  ->where('board_user.isactive', '1');
          })->get();
          
          foreach ($boardMembers as $member) {
              // Different description based on if the member is the one whose role changed
              if ($member->id == $userId) {
                  // Notification for the user whose role was changed
                  $description = "updated your role to \"{$role}\"";
              } else {
                  // Notification for other board members
                  $userName = trim($user->firstname . ' ' . $user->lastname);
                  if (empty($userName)) {
                      $userName = $user->username;
                  }
                  $description = "updated \"{$userName}\" role to \"{$role}\"";
              }
              
              // Don't send notification to the person who performed the action
              if ($member->id != $currentUser->id) {
                  NotificationsController::createNotification(
                      $member->id,
                      'role_updated',
                      $description,
                      $boardId
                  );
              }
          }

          return response()->json([
            'success' => true,
            'message' => 'User role updated successfully'
          ]);

        default:
          return response()->json([
            'success' => false,
            'message' => 'Invalid action. Allowed actions: add, remove, set_role'
          ], 400);
      }

    } catch (\Exception $e) {
      Log::error("Error managing board member: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error managing board member: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Export board data to Excel or PDF
   */
  public function export(Request $request)
  {
    try {
      // Get current user
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      // Validate request
      $request->validate([
        'format' => 'required|in:excel,pdf',
        'board_id' => 'required|integer|exists:boards,id',
        'date_from' => 'nullable|date',
        'date_to' => 'nullable|date|after_or_equal:date_from',
      ]);

      $boardId = $request->input('board_id');
      $format = $request->input('format');
      $dateFrom = $request->input('date_from');
      $dateTo = $request->input('date_to');

      // Get user's role in this board
      $userRole = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');

      if (!$userRole) {
        return response()->json([
          'success' => false,
          'message' => 'You do not have access to this board'
        ], 403);
      }

      $isAdmin = strtolower($userRole) === 'admin';

      // Verify user has access to this board and load cards based on role
      $board = Board::whereHas('users', function ($query) use ($userId) {
        $query->where('users.id', $userId);
      })->with(['lists.cards' => function ($query) use ($dateFrom, $dateTo, $isAdmin, $userId) {
        $query->where('cards.isactive', '1');
        
        // If not admin, only show cards the user is assigned to
        if (!$isAdmin) {
          $query->whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->where('card_user.isactive', '1');
          });
        }
        
        // Apply date filter if provided
        if ($dateFrom) {
          $query->whereDate('cards.created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
          $query->whereDate('cards.created_at', '<=', $dateTo);
        }
        
        $query->orderBy('position');
      }])->findOrFail($boardId);

      // Get all unique custom field names across cards the user can see
      $allCustomFieldNames = CustomField::whereHas('card.list', function ($query) use ($boardId) {
        $query->where('board_id', $boardId);
      })
        ->whereHas('card', function ($query) use ($isAdmin, $userId) {
          $query->where('isactive', '1');
          
          // If not admin, only include custom fields from cards the user is assigned to
                   if (!$isAdmin) {
            $query->whereHas('users', function ($q) use ($userId) {
              $q->where('user_id', $userId)
                ->where('card_user.isactive', '1');
            });
          }
        })
        ->where('isactive', '1')
        ->distinct()
        ->pluck('name')
        ->toArray();

      // Sort custom field names alphabetically for consistent column order
      sort($allCustomFieldNames);

      // Prepare export data
      $exportData = [];
      
      foreach ($board->lists as $list) {
        foreach ($list->cards as $card) {
          // Get custom fields for this card
          $customFieldsMap = [];
          foreach ($card->customFields()->where('isactive', '1')->get() as $field) {
            $customFieldsMap[$field->name] = $field->value;
          }

          // Build row data
          $rowData = [
            'List' => $list->title,
            'Card Title' => $card->title,
            'Description' => strip_tags($card->description ?? ''),
            'Created By' => $card->user_create,
            'Created Date' => $card->created_at ? $card->created_at->format('Y-m-d H:i:s') : '',
            'Due Date' => $card->due_date ? $card->due_date->format('Y-m-d') : '',
            'Status' => $card->isactive == '1' ? 'Active' : 'Archived',
          ];

          // Add custom fields as columns (empty if card doesn't have that field)
          foreach ($allCustomFieldNames as $fieldName) {
            $rowData[$fieldName] = $customFieldsMap[$fieldName] ?? '';
          }

          $exportData[] = $rowData;
        }
      }

      // Generate file based on format
      if ($format === 'excel') {
        return $this->exportToExcel($exportData, $board);
      } else {
        return $this->exportToPDF($exportData, $board);
      }

    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation error',
        'errors' => $e->errors()
      ], 422);
    } catch (\Exception $e) {
      Log::error("Error exporting board: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error exporting board: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Export data to Excel format (.xlsx)
   */
  private function exportToExcel($data, $board)
  {
    $filename = 'board_' . $board->id . '_export_' . date('Y-m-d_His') . '.xlsx';
    
    try {
      // Create new Spreadsheet object
      $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      
      // Set sheet title
      $sheet->setTitle('Board Export');
      
      if (!empty($data)) {
        // Get headers from first row
        $headers = array_keys($data[0]);
        
        // Helper function to convert column index (1-based) to letter
        $getColumnLetter = function($index) {
          $letter = '';
          while ($index > 0) {
            $index--;
            $letter = chr(65 + ($index % 26)) . $letter;
            $index = intdiv($index, 26);
          }
          return $letter;
        };
        
        // Write headers
        $colIndex = 1;
        foreach ($headers as $header) {
          $colLetter = $getColumnLetter($colIndex);
          $sheet->setCellValue($colLetter . '1', $header);
          $colIndex++;
        }
        
        // Style header row
        $headerStyle = [
          'font' => [
            'bold' => true,
            'size' => 12,
            'color' => ['rgb' => 'FFFFFF']
          ],
          'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4']
          ],
          'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
          ],
        ];
        $lastColIndex = count($headers);
        $lastCol = $getColumnLetter($lastColIndex);
        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray($headerStyle);
        
        // Write data rows
        $row = 2;
        foreach ($data as $rowData) {
          $colIndex = 1;
          foreach ($rowData as $value) {
            $colLetter = $getColumnLetter($colIndex);
            $sheet->setCellValue($colLetter . $row, $value);
            $colIndex++;
          }
          $row++;
        }
        
        // Auto-size columns
        for ($colIndex = 1; $colIndex <= $lastColIndex; $colIndex++) {
          $colLetter = $getColumnLetter($colIndex);
          $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }
        
        // Add borders to all data
        $styleArray = [
          'borders' => [
            'allBorders' => [
              'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
              'color' => ['rgb' => '000000'],
            ],
          ],
        ];
        $sheet->getStyle('A1:' . $lastCol . ($row - 1))->applyFromArray($styleArray);
        
        // Freeze header row
        $sheet->freezePane('A2');
      }
      
      // Create writer and save to output
      $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      
      // Set headers for download
      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment; filename="' . $filename . '"');
      header('Cache-Control: max-age=0');
      
      // Write to output
      $writer->save('php://output');
      exit;
      
    } catch (\Exception $e) {
      Log::error("Error generating Excel file: " . $e->getMessage());
      throw $e;
    }
  }

  /**
   * Export data to PDF format
   */
  private function exportToPDF($data, $board)
  {
    // You'll need to have mpdf installed (which you already have based on vendor folder)
    
    $filename = 'board_' . $board->id . '_export_' . date('Y-m-d_His') . '.pdf';
    
    try {
      $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4-L', // Landscape for better table display
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
      ]);

      // Build HTML table
      $html = '<h1 style="text-align: center;">Board Export: ' . htmlspecialchars($board->title) . '</h1>';
      $html .= '<p style="text-align: center; color: #666;">Generated: ' . date('Y-m-d H:i:s') . '</p>';
      $html .= '<table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 10px;">';
      
      if (!empty($data)) {
        // Table headers
        $html .= '<thead><tr style="background-color: #f0f0f0;">';
        foreach (array_keys($data[0]) as $header) {
          $html .= '<th style="text-align: left; font-weight: bold;">' . htmlspecialchars($header) . '</th>';
        }
        $html .= '</tr></thead>';
        
        // Table body
        $html .= '<tbody>';
        foreach ($data as $row) {
          $html .= '<tr>';
          foreach ($row as $cell) {
            $html .= '<td>' . htmlspecialchars($cell) . '</td>';
          }
          $html .= '</tr>';
        }
        $html .= '</tbody>';
      } else {
        $html .= '<tr><td colspan="100%" style="text-align: center; padding: 20px;">No data to export</td></tr>';
      }
      
      $html .= '</table>';

      $mpdf->WriteHTML($html);
      
      return response($mpdf->Output($filename, 'S'), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
      ]);

    } catch (\Exception $e) {
      Log::error("Error generating PDF: " . $e->getMessage());
      throw $e;
    }
  }

  /**
   * Get members for mention system
   * Returns users that are members of the specified board or all users if no board specified
   */
  public function getMembersForMention(Request $request)
  {
    try {
      $query = $request->input('query', '');
      $boardId = $request->input('board_id');

      // Start building the user query
      $usersQuery = User::query()
        ->select('id', 'firstname', 'lastname', 'username', 'email', 'image')
        ->where('isactive', '1');

      // If board ID is provided, filter by board members
      if ($boardId) {
        $usersQuery->whereHas('boards', function ($q) use ($boardId) {
          $q->where('boards.id', $boardId)
            ->where('board_user.isactive', '1');
        });
      }

      // If search query is provided, filter by name, username, or email
      if (!empty($query)) {
        $usersQuery->where(function ($q) use ($query) {
          $q->where('username', 'LIKE', "%{$query}%")
            ->orWhere('firstname', 'LIKE', "%{$query}%")
            ->orWhere('lastname', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%");
        });
      }

      // Get users and limit to 10 results
      $users = $usersQuery->limit(10)->get();

      // Format user data
      $formattedUsers = $users->map(function ($user) {
        $fullName = trim(($user->firstname ?? '') . ' ' . ($user->lastname ?? ''));
        return [
          'id' => $user->id,
          'name' => $fullName ?: $user->username,
          'username' => $user->username ?? explode('@', $user->email ?? '')[0],
          'email' => $user->email,
          'image' => $user->image ? asset('storage/' . $user->image) : null,
          'avatar' => $user->image ? asset('storage/' . $user->image) : asset('img/default-avatar.png'),
        ];
      });

      return response()->json([
        'success' => true,
        'users' => $formattedUsers
      ]);

    } catch (\Exception $e) {
      Log::error('Error fetching members for mention: ' . $e->getMessage());
      Log::error($e->getTraceAsString());
      
      return response()->json([
        'success' => false,
        'message' => 'Error fetching members: ' . $e->getMessage()
      ], 500);
    }
  }
}
