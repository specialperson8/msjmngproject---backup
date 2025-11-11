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
   * Check if current user is super admin (has role 'admins')
   */
  private function isSuperAdmin($user)
  {
    return $user && $user->idroles === 'admins';
  }

  /**
   * Display a listing of the resource.
   */
  public function index($data)
  {
    // Get current user using session (same as PageController)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);

    // Get recently viewed boards (last 5 boards ordered by updated_at)
    if ($isSuperAdmin) {
      // Super admin can see all recently viewed boards
      $data['recently_viewed'] = Board::active()
        ->orderBy('updated_at', 'desc')
        ->take(5)
        ->get();
    } else {
      $data['recently_viewed'] = Board::recentlyViewed($userId, 5)->get();
    }

    // Get my boards (boards created by the current user)
    if ($isSuperAdmin) {
      // Super admin sees ALL boards as "my boards"
      $data['my_boards'] = Board::active()
        ->orderBy('created_at', 'desc')
        ->get();
    } else {
      // Regular users only see their own boards
      $data['my_boards'] = Board::active()
        ->where('user_create', $currentUsername) // Only boards created by this user
        ->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        })
        ->orderBy('created_at', 'desc')
        ->get();
    }

    // Get shared boards (boards where user has access but is not the creator)
    if ($isSuperAdmin) {
      // Super admin doesn't need shared boards section (they see everything in "my boards")
      $data['shared_boards'] = collect(); // Empty collection
    } else {
      $data['shared_boards'] = Board::active()
        ->where('user_create', '!=', $currentUsername) // Exclude boards created by this user
        ->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        })
        ->orderBy('created_at', 'desc')
        ->get();
    }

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
    $isSuperAdmin = $this->isSuperAdmin($user);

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

    // Check if current user is admin of this board or super admin
    $currentUserBoardRole = DB::table('board_user')
      ->where('board_id', $id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    $isAdmin = $isSuperAdmin || ($currentUserBoardRole && strtolower($currentUserBoardRole) === 'admin');

    // Find the board and ensure user has access
    $boardQuery = Board::active()
      ->with([
        'lists' => function ($query) {
          $query->where('isactive', '1')->orderBy('position', 'asc');
        },
        'lists.cards' => function ($query) use ($userId, $isAdmin, $isSuperAdmin) {
          $query->where('isactive', '1')
            ->orderBy('position', 'asc');

          // Only filter by card membership if user is NOT an admin or super admin
          if (!$isAdmin && !$isSuperAdmin) {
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
      ]);

    // Super admin can access any board, regular users need to be members
    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $data['board'] = $boardQuery->findOrFail($id);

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
    
    // Super admin always has 'admin' role, otherwise use the board role
    if ($isSuperAdmin) {
      $data['current_user_role'] = 'admin';
    } else {
      $data['current_user_role'] = $currentUserBoardPivot ? strtolower($currentUserBoardPivot->role_in_board) : null;
    }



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
    // AJAX: Move card (check specific actions first)
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_card') {
      return $this->moveCard(request(), $data);
    }

    // AJAX: Move list
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_list') {
      return $this->moveList(request(), $data);
    }

    // AJAX: Update board title (specific action)
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_board_title') {
      return $this->updateBoardTitle(request(), $data);
    }

    // AJAX: Update list title (specific action)
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_list_title') {
      return $this->updateListTitle(request(), $data);
    }

    // AJAX: Update card details
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_card') {
      return $this->updateCard(request(), $data);
    }

    // AJAX: Update board (full edit) - check this last as it only requires 'title'
    if (request()->ajax() && request()->has('title')) {
      return $this->updateBoard(request(), $data);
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
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Get board ID from the data array
      $boardId = $data['idencrypt'];

      // Find the board and ensure user has access and is admin
      $boardQuery = Board::query();
      if (!$isSuperAdmin) {
        $boardQuery->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1')
            ->where('board_user.role_in_board', 'admin'); // Only admin can archive
        });
      }
      $board = $boardQuery->findOrFail($boardId);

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
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardId = $request->get('card_id');

    // Find the card and ensure user has access through board membership
    $cardQuery = Card::with([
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
      'activities' => function ($query) use ($userId, $isSuperAdmin) {
        $query->with('user')
          ->where('isactive', '1');
        
        // Super admin can see all activities, regular users only see their own
        if (!$isSuperAdmin) {
          $query->where('user_id', $userId);
        }
        
        $query->orderBy('created_at', 'desc');
      },
    ]);

    // Super admin can access any card, regular users need board membership
    if (!$isSuperAdmin) {
      $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $card = $cardQuery->findOrFail($cardId);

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
    $isAdmin = $isSuperAdmin || (strtolower($userRole) === 'admin');

    // Determine if user can edit card (super admin, board admin, or card creator)
    $canEdit = $isSuperAdmin || $isAdmin || $isCardCreator;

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
        'reminder_days_before' => $card->reminder_days_before,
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
              'updated_at' => $comment->updated_at,
              'is_edited' => $comment->created_at->ne($comment->updated_at), // Check if edited
              'user_create' => $comment->user_create,
              'user_id' => $comment->user_id,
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
                  'updated_at' => $reply->updated_at,
                  'is_edited' => $reply->created_at->ne($reply->updated_at), // Check if edited
                  'user_id' => $reply->user_id,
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
    $isSuperAdmin = $this->isSuperAdmin($user);
    $boardId = $request->get('board_id');
    $listTitle = $request->get('list_title');

    // Check if user is admin of this board
    $userRole = DB::table('board_user')
      ->where('board_id', $boardId)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    // Only admins (or super admins) can create lists
    $isAdmin = $isSuperAdmin || (strtolower($userRole) === 'admin');
    
    if (!$isAdmin) {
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
    $boardQuery = Board::query();
    
    // Super admin can access any board, regular users need membership
    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    
    $board = $boardQuery->findOrFail($boardId);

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
    $isSuperAdmin = $this->isSuperAdmin($user);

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
      $boardQuery = Board::query();
      if (!$isSuperAdmin) {
        $boardQuery->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1')
            ->where('board_user.role_in_board', 'admin'); // Only admin can edit
        });
      }
      $board = $boardQuery->findOrFail($boardId);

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
    $isSuperAdmin = $this->isSuperAdmin($user);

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
      $listQuery = BoardList::query();
      
      // Super admin can access any list, regular users need board membership
      if (!$isSuperAdmin) {
        $listQuery->whereHas('board.users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        });
      }
      
      $list = $listQuery->findOrFail($listId);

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
   * Update board title
   */
  public function updateBoardTitle(Request $request, $data)
  {
    try {
      // Get current user using session (same pattern as other methods)
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);
      $boardId = $request->get('board_id'); // Get board ID from request body
      $newTitle = $request->get('title');

      // Validate input
      $validated = $request->validate([
        'board_id' => 'required|numeric|exists:boards,id',
        'title' => 'required|string|max:150',
      ], [
        'board_id.required' => 'ID board wajib diisi.',
        'board_id.numeric' => 'ID board harus berupa angka.',
        'board_id.exists' => 'Board yang dipilih tidak ditemukan.',
        'title.required' => 'Judul board wajib diisi.',
        'title.string' => 'Judul board harus berupa teks.',
        'title.max' => 'Judul board tidak boleh lebih dari 150 karakter.',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    // Find the board and ensure user has access
    $boardQuery = Board::query();
    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    $board = $boardQuery->findOrFail($boardId);

    // Check if user is admin of this board (super admin bypasses)
    $isAdmin = $isSuperAdmin;
    if (!$isSuperAdmin) {
      $userRole = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');

      $isAdmin = $userRole && strtolower($userRole) === 'admin';
    }

    // Only admins can update board title
    if (!$isAdmin) {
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
    try {
      // Get current user using session (same pattern as other methods)
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);
      $listId = $request->get('list_id'); // Get list ID from request body
      $newTitle = $request->get('title');

      // Validate input
      $validated = $request->validate([
        'list_id' => 'required|numeric|exists:lists,id',
        'title' => 'required|string|max:150',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    // Find the list and ensure user has access
    $listQuery = BoardList::query();
    
    if (!$isSuperAdmin) {
      $listQuery->whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    
    $list = $listQuery->findOrFail($listId);

    // Check if user is admin of this board
    $userRole = DB::table('board_user')
      ->where('board_id', $list->board_id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    $isAdmin = $isSuperAdmin || (strtolower($userRole) === 'admin');

    // Only admins can update list titles
    if (!$isAdmin) {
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
    // Get current user using session (same pattern as other methods)
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardId = $request->get('card_id');
    $field = $request->get('field');
    $value = $request->get('value');

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'field' => 'required|string|in:title,description,due_date,members,attachments,custom_fields',
      'value' => 'nullable',
    ]);

    try {
      // Find the card and ensure user has access
      $cardQuery = Card::query();
      
      if (!$isSuperAdmin) {
        $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        });
      }
      
      $card = $cardQuery->findOrFail($cardId);

      // Store old value before updating
      $oldValue = null;
      if (in_array($field, ['title', 'description', 'due_date'])) {
        $oldValue = $card->{$field};
      }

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

              // Verify the user exists, is active, and is a member of this board (super admin bypasses board membership check)
              $memberUserQuery = User::where('id', $memberId)
                ->where('isactive', '1');
              
              if (!$isSuperAdmin) {
                $memberUserQuery->whereHas('boards', function ($query) use ($card) {
                  $query->where('board_id', $card->list->board_id)
                    ->where('board_user.isactive', '1');
                });
              }
              
              $memberUser = $memberUserQuery->first();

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

          // Delete removed attachments (hard delete)
          foreach ($existingAttachments as $id => $attachment) {
            if (! in_array($id, $processedIds)) {
              // Delete file from storage if it's a file attachment (not a link)
              if ($attachment->type !== 'link' && $attachment->file_path) {
                $filePath = public_path($attachment->file_path);
                if (file_exists($filePath)) {
                  unlink($filePath);
                }
              }

              // Record activity for attachment removal
              $boardId = $card->list->board_id;
              $cardMembers = $card->users()->pluck('user_id');
              $boardAdmins = DB::table('board_user')
                ->where('board_id', $boardId)
                ->where('role_in_board', 'admin')
                ->where('isactive', '1')
                ->pluck('user_id');
              $usersToNotify = $cardMembers->merge($boardAdmins)->unique();

              foreach ($usersToNotify as $memberId) {
                NotificationsController::createNotification(
                  $memberId,
                  'attachment_removed',
                  'removed attachment "' . $attachment->filename . '" from card "' . $card->title . '"',
                  $boardId,
                  $card->id
                );
              }

              // Delete from database
              $attachment->delete();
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

      // Record activity for ALL card members and board admins (including the updater)
      // Filtering of own actions happens in display layer
      if ($field !== 'members') {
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

        // Generate description based on field type
        $description = '';
        switch ($field) {
          case 'title':
            $description = 'updated card title "' . $oldValue . '" to "' . $value . '"';
            break;
          case 'description':
            $description = 'updated card "' . $card->title . '" description';
            break;
          case 'due_date':
            if ($value) {
              $description = 'set due date for card "' . $card->title . '" to ' . date('M d, Y', strtotime($value));
            } else {
              $description = 'removed due date from card "' . $card->title . '"';
            }
            break;
          case 'custom_fields':
            $description = 'updated custom fields on card "' . $card->title . '"';
            break;
          case 'attachments':
            // Note: attachments are handled separately in the uploadAttachment method
            // This case shouldn't normally be reached, but keeping it for completeness
            $description = 'updated attachments on card "' . $card->title . '"';
            break;
          default:
            $description = 'updated card "' . $card->title . '" (' . $field . ')';
            break;
        }

        foreach ($usersToNotify as $memberId) {
          NotificationsController::createNotification(
            $memberId,
            'card_updated',
            $description,
            $boardId,
            $card->id,
            [
              'field' => $field,
              'old_value' => $oldValue,
              'new_value' => $value
            ]
          );
        }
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
   * Create a new custom field for a card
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
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Check if user has access to this card
      $cardQuery = Card::query();
      
      if (!$isSuperAdmin) {
        $cardQuery->whereHas('list.board.users', function ($query) use ($currentUsername) {
          $query->where('username', $currentUsername)
            ->where('board_user.isactive', '1');
        });
      }
      
      $card = $cardQuery->findOrFail($validated['card_id']);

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
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Find the custom field and check access
      $customFieldQuery = CustomField::query();
      if (!$isSuperAdmin) {
        $customFieldQuery->whereHas('card.list.board.users', function ($query) use ($currentUsername) {
          $query->where('username', $currentUsername)
            ->where('board_user.isactive', '1');
        });
      }
      $customField = $customFieldQuery->findOrFail($fieldId);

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
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Find the custom field and check access
      $customFieldQuery = CustomField::query();
      if (!$isSuperAdmin) {
        $customFieldQuery->whereHas('card.list.board.users', function ($query) use ($currentUsername) {
          $query->where('username', $currentUsername)
            ->where('board_user.isactive', '1');
        });
      }
      $customField = $customFieldQuery->findOrFail($fieldId);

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
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Check if user has access to the card's board
      $cardQuery = Card::query();
      if (!$isSuperAdmin) {
        $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        });
      }
      $card = $cardQuery->find($cardId);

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
          'added attachment "' . $file->getClientOriginalName() . '" to card "' . $card->title . '"',
          $boardId,
          $card->id
        );
      }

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
    $isSuperAdmin = $this->isSuperAdmin($user);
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
    $cardQuery = Card::query();
    
    if (!$isSuperAdmin) {
      $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    
    $card = $cardQuery->findOrFail($cardId);

    // Check if user is admin or card creator
    $userRole = DB::table('board_user')
      ->where('board_id', $card->list->board_id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    $isAdmin = $isSuperAdmin || (strtolower($userRole) === 'admin');

    if (!$isAdmin) {
      return response()->json([
        'success' => false,
        'message' => 'Only admins can move cards'
      ], 403);
    }

    // Verify the target list exists and user has access to it
    $targetListQuery = BoardList::query();
    
    if (!$isSuperAdmin) {
      $targetListQuery->whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    
    $targetList = $targetListQuery->findOrFail($newListId);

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

    // Record activity for card move - notify ALL card members and board admins
    // Filtering of own actions happens in display layer
    if ($oldListId !== $newListId) {
      $boardId = $targetList->board_id;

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
          'moved card "' . $card->title . '" from "' . $oldList->title . '" to "' . $targetList->title . '"',
          $boardId,
          $card->id
        );
      }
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
    $isSuperAdmin = $this->isSuperAdmin($user);
    $listId = $request->get('list_id');
    $newBoardId = $request->get('board_id'); // Optional, if moving between boards
    $newPosition = $request->get('position');

    $request->validate([
      'list_id' => 'required|integer|exists:lists,id',
      'board_id' => 'required|integer|exists:boards,id',
      'position' => 'required|integer|min:0',
    ]);

    // Find the list and ensure user has access (load with board relationship)
    $listQuery = BoardList::with('board');
    
    if (!$isSuperAdmin) {
      $listQuery->whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    
    $list = $listQuery->findOrFail($listId);

    // Verify the target board exists and user has access
    $boardQuery = Board::query();
    
    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    
    $targetBoard = $boardQuery->findOrFail($newBoardId);

    // Store old board info BEFORE any changes
    $oldBoardId = (int)$list->board_id;
    $oldBoardTitle = $list->board->title;

    // Cast new board ID to int for proper comparison
    $newBoardId = (int)$newBoardId;

    // Check if user is admin of the target board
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

    // Update the list's board (if moving between boards)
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

    // Create notification for list move - notify board admins (excluding the person who moved it)
    if ($oldBoardId !== $newBoardId) {
      // Moving between different boards

      // Get source board admins (where list moved FROM)
      $sourceBoardAdminIds = DB::table('board_user')
        ->where('board_id', $oldBoardId)
        ->where('role_in_board', 'admin')
        ->where('isactive', '1')
        ->where('user_id', '!=', $userId)
        ->pluck('user_id');

      // Get destination board admins (where list moved TO)
      $targetBoardAdminIds = DB::table('board_user')
        ->where('board_id', $newBoardId)
        ->where('role_in_board', 'admin')
        ->where('isactive', '1')
        ->where('user_id', '!=', $userId)
        ->pluck('user_id');

      // Find admins who belong to BOTH boards
      $bothBoardAdmins = $sourceBoardAdminIds->intersect($targetBoardAdminIds);

      // Find admins only in source board
      $onlySourceAdmins = $sourceBoardAdminIds->diff($targetBoardAdminIds);

      // Find admins only in destination board
      $onlyTargetAdmins = $targetBoardAdminIds->diff($sourceBoardAdminIds);

      // Notify admins who are in BOTH boards (send single notification to new board)
      foreach ($bothBoardAdmins as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'list_moved',
          "moved list \"{$list->title}\" from \"{$oldBoardTitle}\" to \"{$targetBoard->title}\"",
          $newBoardId
        );
      }

      // Notify admins ONLY in source board
      foreach ($onlySourceAdmins as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'list_moved',
          "moved list \"{$list->title}\" from \"{$oldBoardTitle}\" to \"{$targetBoard->title}\"",
          $oldBoardId
        );
      }

      // Notify admins ONLY in destination board
      foreach ($onlyTargetAdmins as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'list_moved',
          "moved list \"{$list->title}\" from \"{$oldBoardTitle}\" to \"{$targetBoard->title}\"",
          $newBoardId
        );
      }
    } else {
      // Moving within the same board (position change) - notify board admins
      $boardAdmins = User::whereHas('boards', function ($query) use ($newBoardId) {
        $query->where('board_id', $newBoardId)
          ->where('board_user.role_in_board', 'admin')
          ->where('board_user.isactive', '1');
      })->where('id', '!=', $userId)->get();

      foreach ($boardAdmins as $admin) {
        NotificationsController::createNotification(
          $admin->id,
          'list_reordered',
          "reordered list \"{$list->title}\"",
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
   * Fetch available users for member selection with pagination and search
   */
  public function getUsers($data = null)
  {
    // Get current user using session
    $currentUsername = session('username');

    // Validate session
    if (!$currentUsername) {
      return response()->json([
        'success' => false,
        'message' => 'Unauthorized - No active session',
      ], 401);
    }

    $user = User::find($currentUsername);

    if (!$user) {
      return response()->json([
        'success' => false,
        'message' => 'User not found',
      ], 404);
    }

    // Get pagination and search parameters
    $perPage = request()->get('per_page', 20); // Default 20 users per page
    $page = request()->get('page', 1);
    $search = request()->get('search', '');

    // Build query
    $query = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
      ->where('isactive', '1')
      ->where('username', '!=', $currentUsername);

    // Apply search filter if provided
    if (!empty($search)) {
      $query->where(function ($q) use ($search) {
        $q->where('firstname', 'like', '%' . $search . '%')
          ->orWhere('lastname', 'like', '%' . $search . '%')
          ->orWhere('username', 'like', '%' . $search . '%')
          ->orWhere('email', 'like', '%' . $search . '%')
          ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ['%' . $search . '%']);
      });
    }

    // Get paginated results
    $users = $query->orderBy('firstname', 'asc')
      ->paginate($perPage, ['*'], 'page', $page);

    // Format users
    $formattedUsers = $users->map(function ($user) {
      return [
        'id' => $user->id,
        'username' => $user->username,
        'name' => $user->firstname . ' ' . $user->lastname,
        'email' => $user->email,
        'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg'),
      ];
    });

    return response()->json([
      'success' => true,
      'users' => $formattedUsers,
      'pagination' => [
        'current_page' => $users->currentPage(),
        'last_page' => $users->lastPage(),
        'per_page' => $users->perPage(),
        'total' => $users->total(),
        'has_more' => $users->hasMorePages(),
      ],
    ]);
  }

  /**
   * Fetch available board members with pagination and search
   */
  public function getBoardMembersWithPagination(Request $request)
  {
    try {
      // Get current user using session
      $currentUsername = session('username');

      // Validate session
      if (!$currentUsername) {
        return response()->json([
          'success' => false,
          'message' => 'Unauthorized - No active session',
        ], 401);
      }

      $user = User::find($currentUsername);

      if (!$user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found',
        ], 404);
      }

      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Get board ID from request
      $boardId = $request->get('board_id');

      if (!$boardId) {
        return response()->json([
          'success' => false,
          'message' => 'Board ID is required',
        ], 400);
      }

      // Verify user has access to this board (super admin bypasses)
      $boardQuery = Board::query();
      if (!$isSuperAdmin) {
        $boardQuery->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        });
      }
      $board = $boardQuery->find($boardId);

      if (!$board) {
        return response()->json([
          'success' => false,
          'message' => 'Board not found or access denied',
        ], 403);
      }

      // Get pagination and search parameters
      $perPage = $request->get('per_page', 20); // Default 20 users per page
      $page = $request->get('page', 1);
      $search = $request->get('search', '');

      // Fetch only users who are members of this specific board
      $query = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
        ->whereHas('boards', function ($query) use ($boardId) {
          $query->where('board_id', $boardId)
            ->where('board_user.isactive', '1');
        })
        ->where('username', '!=', $currentUsername) // Exclude current user
        ->where('idroles', '!=', 'admins'); // Exclude super admin

      // Apply search filter if provided
      if (!empty($search)) {
        $query->where(function ($q) use ($search) {
          $q->where('firstname', 'like', '%' . $search . '%')
            ->orWhere('lastname', 'like', '%' . $search . '%')
            ->orWhere('username', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ['%' . $search . '%']);
        });
      }

      // Get paginated results
      $users = $query->orderBy('firstname', 'asc')
        ->paginate($perPage, ['*'], 'page', $page);

      // Format users
      $formattedUsers = $users->map(function ($user) {
        return [
          'id' => $user->id,
          'username' => $user->username,
          'name' => $user->firstname . ' ' . $user->lastname,
          'email' => $user->email,
          'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg'),
        ];
      });

      return response()->json([
        'success' => true,
        'users' => $formattedUsers,
        'pagination' => [
          'current_page' => $users->currentPage(),
          'last_page' => $users->lastPage(),
          'per_page' => $users->perPage(),
          'total' => $users->total(),
          'has_more' => $users->hasMorePages(),
        ],
      ]);
    } catch (\Exception $e) {
      Log::error("Error fetching board members: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Failed to fetch board members: ' . $e->getMessage(),
      ], 500);
    }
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
   * Get board members for editing (API endpoint)
   */
  public function getBoardMembers($id)
  {
    try {
      // Get current user using session
      $currentUsername = session('username');
      $user = User::find($currentUsername);

      if (!$user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found',
        ], 404);
      }

      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Verify user has access to this board (super admin bypasses)
      $boardQuery = Board::query();
      if (!$isSuperAdmin) {
        $boardQuery->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        });
      }
      $board = $boardQuery->find($id);

      if (!$board) {
        return response()->json([
          'success' => false,
          'message' => 'Board not found or access denied',
        ], 403);
      }

      // Fetch board members with their roles
      $members = DB::table('users')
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
        ->where('users.username', '!=', $currentUsername) // Exclude current user
        ->where('users.idroles', '!=', 'admins') // Exclude super admin
        ->orderBy('users.firstname', 'asc')
        ->get();

      $formattedMembers = $members->map(function ($member) {
        return [
          'id' => $member->id,
          'username' => $member->username,
          'name' => $member->firstname . ' ' . $member->lastname,
          'email' => $member->email,
          'image' => $member->image ? asset('storage/' . $member->image) : asset('assets/img/team-2.jpg'),
          'role' => $member->role,
        ];
      });

      return response()->json([
        'success' => true,
        'members' => $formattedMembers,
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
    $isSuperAdmin = $this->isSuperAdmin($user);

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

      // Verify user has access to this board (super admin bypasses)
      if (!$isSuperAdmin) {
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
   * Create a reply to a comment
   */
  public function createReply(Request $request)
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
      'parent_comment_id' => 'required|integer|exists:comments,id',
      'reply_to_reply_id' => 'nullable|integer|exists:comment_replies,id',
      'content' => 'required|string|max:1000',
      'original_message' => 'nullable|array',
      'original_message.author' => 'nullable|string',
      'original_message.content' => 'nullable|string',
      'original_message.type' => 'nullable|string|in:comment,reply',
    ]);

    try {
      $parentCommentId = $request->get('parent_comment_id');
      $replyToReplyId = $request->get('reply_to_reply_id');
      $content = $request->get('content');
      $originalMessage = $request->get('original_message');

      // Get the parent comment with its card and board
      $parentComment = Comment::with(['card.list.board'])
        ->where('id', $parentCommentId)
        ->where('isactive', '1')
        ->first();

      if (!$parentComment) {
        return response()->json([
          'success' => false,
          'message' => 'Parent comment not found'
        ], 404);
      }

      $cardId = $parentComment->card_id;
      $boardId = $parentComment->card->list->board->id;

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

      // Create the reply
      $reply = CommentReply::create([
        'parent_comment_id' => $parentCommentId,
        'reply_to_reply_id' => $replyToReplyId,
        'card_id' => $cardId,
        'user_id' => $userId,
        'content' => $content,
        'original_message' => $originalMessage,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Load the user relationship
      $reply->load('user');

      // Create notification for reply
      NotificationsController::createNotification(
        $userId,
        'reply_added',
        'You replied to a comment on card "' . $parentComment->card->title . '"',
        $boardId,
        $cardId
      );

      // Notify the original comment author (if different from reply author)
      if ($parentComment->user_id != $userId) {
        NotificationsController::createNotification(
          $parentComment->user_id,
          'reply_received',
          $user->firstname . ' ' . $user->lastname . ' replied to your comment on card "' . $parentComment->card->title . '"',
          $boardId,
          $cardId
        );
      }

      return response()->json([
        'success' => true,
        'message' => 'Reply added successfully',
        'reply' => [
          'id' => $reply->id,
          'parent_comment_id' => $reply->parent_comment_id,
          'content' => $reply->content,
          'original_message' => $reply->original_message,
          'created_at' => $reply->created_at,
          'user' => [
            'id' => $reply->user->id,
            'name' => trim($reply->user->firstname . ' ' . $reply->user->lastname),
            'image' => $reply->user->image ? asset('storage/' . $reply->user->image) : asset('assets/img/team-2.jpg')
          ]
        ]
      ]);
    } catch (\Exception $e) {
      Log::error("Error creating reply: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error creating reply: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Add or update a reaction to a comment
   */
  public function addReaction(Request $request)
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

      // Check if user already has this reaction on this comment
      $existingReaction = CommentReaction::where('comment_id', $commentId)
        ->where('user_id', $userId)
        ->where('emoji', $emoji)
        ->first();

      if ($existingReaction) {
        // Remove existing reaction (toggle off)
        $existingReaction->delete();

        // Get updated reaction data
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
          'action' => 'removed',
          'reaction_data' => $reactionData
        ]);
      }

      // Create the reaction
      $reaction = CommentReaction::create([
        'comment_id' => $commentId,
        'user_id' => $userId,
        'emoji' => $emoji,
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      // Load the user relationship
      $reaction->load('user');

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
        'message' => 'Reaction added successfully',
        'action' => 'added',
        'reaction' => [
          'id' => $reaction->id,
          'comment_id' => $reaction->comment_id,
          'emoji' => $reaction->emoji,
          'user' => [
            'id' => $reaction->user->id,
            'name' => trim($reaction->user->firstname . ' ' . $reaction->user->lastname),
          ]
        ],
        'reaction_data' => $reactionData
      ]);
    } catch (\Exception $e) {
      Log::error("Error adding reaction: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error adding reaction: ' . $e->getMessage()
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
  public function updateComment(Request $request, $commentId)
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
    $isSuperAdmin = $this->isSuperAdmin($user);

    // Validate input
    $request->validate([
      'content' => 'required|string|max:1000',
    ]);

    try {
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

      // Verify user is the comment author or super admin
      if (!$isSuperAdmin && $comment->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only edit your own comments'
        ], 403);
      }

      // Update the comment
      $comment->content = $request->input('content');
      $comment->user_update = $currentUsername;
      $comment->save();

      // Load user relationship
      $comment->load('user');

      return response()->json([
        'success' => true,
        'message' => 'Comment updated successfully',
        'comment' => [
          'id' => $comment->id,
          'content' => NotificationsController::formatMentionsInContent($comment->content),
          'raw_content' => $comment->content,
          'updated_at' => $comment->updated_at,
          'is_edited' => true, // Always true after editing
          'user' => [
            'id' => $comment->user->id,
            'name' => trim($comment->user->firstname . ' ' . $comment->user->lastname),
            'image' => $comment->user->image ? asset('storage/' . $comment->user->image) : asset('assets/img/team-2.jpg')
          ]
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
   * Delete a comment
   */
  public function deleteComment(Request $request, $commentId)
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
    $isSuperAdmin = $this->isSuperAdmin($user);

    try {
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

      // Verify user is the comment author or super admin
      if (!$isSuperAdmin && $comment->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only delete your own comments'
        ], 403);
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

      // Get updated comments count for this card
      $commentsCount = Comment::where('card_id', $comment->card_id)
        ->where('isactive', '1')
        ->count();

      return response()->json([
        'success' => true,
        'message' => 'Comment deleted successfully',
        'comments_count' => $commentsCount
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
  public function updateReply(Request $request, $replyId)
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
    $isSuperAdmin = $this->isSuperAdmin($user);

    // Validate input
    $request->validate([
      'content' => 'required|string|max:1000',
    ]);

    try {
      // Get the reply with its parent comment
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

      // Verify user is the reply author or super admin
      if (!$isSuperAdmin && $reply->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only edit your own replies'
        ], 403);
      }

      // Update the reply
      $reply->content = $request->input('content');
      $reply->user_update = $currentUsername;
      $reply->save();

      // Load user relationship
      $reply->load('user');

      return response()->json([
        'success' => true,
        'message' => 'Reply updated successfully',
        'reply' => [
          'id' => $reply->id,
          'content' => NotificationsController::formatMentionsInContent($reply->content),
          'raw_content' => $reply->content,
          'updated_at' => $reply->updated_at,
          'is_edited' => true, // Always true after editing
          'user' => [
            'id' => $reply->user->id,
            'name' => trim($reply->user->firstname . ' ' . $reply->user->lastname),
            'image' => $reply->user->image ? asset('storage/' . $reply->user->image) : asset('assets/img/team-2.jpg')
          ]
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
   * Delete a reply
   */
  public function deleteReply(Request $request, $replyId)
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
    $isSuperAdmin = $this->isSuperAdmin($user);

    try {
      // Get the reply with its parent comment
      $reply = CommentReply::with(['parentComment.card'])
        ->where('id', $replyId)
        ->where('isactive', '1')
        ->first();

      if (!$reply) {
        return response()->json([
          'success' => false,
          'message' => 'Reply not found'
        ], 404);
      }

      // Verify user is the reply author or super admin
      if (!$isSuperAdmin && $reply->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only delete your own replies'
        ], 403);
      }

      // Soft delete the reply
      $reply->isactive = '0';
      $reply->user_update = $currentUsername;
      $reply->save();

      // Also soft delete all child replies (nested replies)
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
   * Update card reminder
   */
  public function updateReminder(Request $request)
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
    $isSuperAdmin = $this->isSuperAdmin($user);

    // Validate input
    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'reminder_days_before' => 'nullable|integer|in:1,2,3,7',
    ]);

    try {
      $cardId = $request->input('card_id');
      $reminderDaysBefore = $request->input('reminder_days_before');

      // Get the card with its board
      $card = Card::with(['list.board'])->find($cardId);

      if (!$card) {
        return response()->json([
          'success' => false,
          'message' => 'Card not found'
        ], 404);
      }

      // Get board
      $board = $card->list->board;
      
      // Check if user has access to this board (super admin bypasses)
      if (!$isSuperAdmin) {
        $hasAccess = $board->users()
          ->where('user_id', $userId)
          ->where('board_user.isactive', '1')
          ->exists();

        if (!$hasAccess) {
          return response()->json([
            'success' => false,
            'message' => 'You do not have access to this card'
          ], 403);
        }
      }

      // Check if user is card creator or board admin (super admin bypasses)
      if (!$isSuperAdmin) {
        $cardCreator = User::where('username', $card->user_create)->first();
        $isCardCreator = $cardCreator && $cardCreator->id === $userId;
        
        // Check if user is board admin
        $userRole = DB::table('board_user')
          ->where('board_id', $board->id)
          ->where('user_id', $userId)
          ->where('isactive', '1')
          ->value('role_in_board');
        
        $isBoardAdmin = $userRole && strtolower($userRole) === 'admin';

        // Only card creator or board admin can set/modify reminders
        if (!$isCardCreator && !$isBoardAdmin) {
          return response()->json([
            'success' => false,
            'message' => 'Only the card creator or board admin can set reminders'
          ], 403);
        }
      }

      // Update the reminder
      $card->reminder_days_before = $reminderDaysBefore;
      $card->user_update = $currentUsername;
      $card->save();

      return response()->json([
        'success' => true,
        'message' => $reminderDaysBefore ? 'Reminder set successfully' : 'Reminder cleared successfully',
        'reminder_days_before' => $reminderDaysBefore
      ]);
    } catch (\Exception $e) {
      Log::error("Error updating reminder: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Error updating reminder: ' . $e->getMessage()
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
        'updated_at' => $childReply->updated_at,
        'is_edited' => $childReply->created_at->ne($childReply->updated_at),
        'user_id' => $childReply->user_id,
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

      $isSuperAdmin = $this->isSuperAdmin($currentUser);

      // Check if current user has permission to manage board members
      // (owner or admin can manage members, super admin bypasses)
      $canManage = $isSuperAdmin;
      if (!$isSuperAdmin) {
        $isOwner = $board->user_create === $currentUser->username;
        $userRole = DB::table('board_user')
          ->where('board_id', $boardId)
          ->where('user_id', $currentUser->id)
          ->where('isactive', '1')
          ->value('role_in_board');

        $canManage = $isOwner || $userRole === 'admin';
      }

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
        $getColumnLetter = function ($index) {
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
        ->where('isactive', '1')
        ->where('idroles', '!=', 'admins'); // Exclude super admin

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
