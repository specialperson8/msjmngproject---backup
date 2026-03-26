<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Attachment;
use Illuminate\Support\Facades\DB;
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
use Illuminate\Support\Facades\Cache;

class BoardsController extends Controller
{
  /**
   * Check if current user is super admin
   */
  private function isSuperAdmin($user)
  {
    return $user && $user->idroles === 'admins';
  }

  /**
   * Get board admin user IDs with caching (60 second TTL)
   */
  private function getBoardAdminIds(int $boardId)
  {
    return Cache::remember("board_admins_{$boardId}", 60, function () use ($boardId) {
      return DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('role_in_board', 'admin')
        ->where('isactive', '1')
        ->pluck('user_id');
    });
  }

  /**
   * Get card member IDs (uses loaded relation if available)
   */
  private function getCardMemberIds(Card $card)
  {
    return $card->relationLoaded('users')
      ? $card->users->pluck('id')
      : $card->users()->pluck('user_id');
  }

  /**
   * Get merged list of users to notify (card members + board admins), excluding specified IDs
   */
  private function getUsersToNotify(Card $card, array $exceptIds = [])
  {
    $boardId = $card->list->board_id ?? $card->list->board->id;
    $members = $this->getCardMemberIds($card);
    $admins = $this->getBoardAdminIds($boardId);
    $merged = $members->merge($admins)->unique();

    if (!empty($exceptIds)) {
      $merged = $merged->diff($exceptIds);
    }

    return $merged->values();
  }

  /**
   * Display a listing of the resource.
   */
  public function index($data)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);

    if (!$user) {
      abort(401, 'User not authenticated');
    }

    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);

    $boardColumns = ['id', 'title', 'image_path', 'user_create', 'created_at', 'updated_at', 'isactive'];

    // Exclude MIS Intern boards from Boards menu
    $excludeMis = function ($query) {
      $query->where(function ($q) {
        $q->where('enable_mis', false)->orWhereNull('enable_mis');
      });
    };

    if ($isSuperAdmin) {
      $data['recently_viewed'] = Board::select($boardColumns)
        ->active()
        ->where(function ($q) {
          $q->where('enable_mis', false)->orWhereNull('enable_mis');
        })
        ->orderBy('updated_at', 'desc')
        ->limit(5)
        ->get();
    } else {
      $data['recently_viewed'] = Board::select($boardColumns)
        ->recentlyViewed($userId, 5)
        ->where(function ($q) {
          $q->where('enable_mis', false)->orWhereNull('enable_mis');
        })
        ->get();
    }

    if ($isSuperAdmin) {
      $data['my_boards'] = Board::select($boardColumns)
        ->active()
        ->where(function ($q) {
          $q->where('enable_mis', false)->orWhereNull('enable_mis');
        })
        ->orderBy('created_at', 'desc')
        ->get();
      $data['shared_boards'] = collect();
    } else {
      $allUserBoards = Board::select($boardColumns)
        ->active()
        ->where(function ($q) {
          $q->where('enable_mis', false)->orWhereNull('enable_mis');
        })
        ->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1');
        })
        ->orderBy('created_at', 'desc')
        ->get();

      // Split boards in memory
      $data['my_boards'] = $allUserBoards->where('user_create', $currentUsername)->values();
      $data['shared_boards'] = $allUserBoards->where('user_create', '!=', $currentUsername)->values();
    }

    $data['available_users'] = collect([]);

    return view($data['url'], $data);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store($data)
  {
    if (request()->ajax() && request()->has('card_title')) {
      return $this->createCard(request());
    }

    if (request()->ajax() && request()->has('title')) {
      return $this->createBoard(request());
    }

    if (request()->ajax() && request()->has('list_title')) {
      return $this->createList(request());
    }

    if (request()->ajax() && request()->has('comment_content')) {
      return $this->createComment(request());
    }
  }

  /**
   * Display the specified resource.
   */
  public function show($data)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);

    if (request()->ajax() && request()->has('card_id')) {
      return $this->getCard(request());
    }

    if (request()->ajax() && request()->has('list_title')) {
      return $this->createList(request());
    }

    $id = $data['idencrypt'];
    $data['current_user_id'] = $userId;

    $currentUserBoardRole = $isSuperAdmin ? 'admin' : DB::table('board_user')
      ->where('board_id', $id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    $isAdmin = $isSuperAdmin || ($currentUserBoardRole && strtolower($currentUserBoardRole) === 'admin');

    $boardQuery = Board::active()
      ->with([
        'lists' => function ($query) {
          $query->where('isactive', '1')->orderBy('position', 'asc');
        },
        'lists.cards' => function ($query) use ($userId, $isAdmin) {
          $query->select(['id', 'list_id', 'title', 'due_date', 'position', 'user_create', 'created_at', 'isactive'])
            ->where('isactive', '1')
            ->orderBy('position', 'asc');

          if (!$isAdmin) {
            $query->whereHas('users', function ($q) use ($userId) {
              $q->where('user_id', $userId)
                ->where('card_user.isactive', '1');
            });
          }

          $query->withCount([
            'comments' => fn($q) => $q->where('isactive', '1'),
            'attachments' => fn($q) => $q->where('isactive', '1')
          ]);
        },
      ]);

    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $data['board'] = $boardQuery->findOrFail($id);
    $data['lists'] = $data['board']->lists;

    $data['cards_by_list'] = [];
    foreach ($data['lists'] as $list) {
      $data['cards_by_list'][$list->id] = $list->cards;
    }

    $data['board']->touch();

    $boardMembers = DB::table('users')
      ->select('users.id', 'users.username', 'users.firstname', 'users.lastname', 'users.email', 'users.image', 'board_user.role_in_board as role')
      ->join('board_user', 'users.id', '=', 'board_user.user_id')
      ->where('board_user.board_id', $id)
      ->where('board_user.isactive', '1')
      ->where('users.idroles', '!=', 'admins')
      ->orderBy('users.firstname', 'asc')
      ->get();

    $defaultImage = asset('assets/img/team-2.jpg');
    $mapUserData = function ($userItem) use ($defaultImage) {
      return [
        'id' => $userItem->id,
        'username' => $userItem->username,
        'name' => $userItem->firstname . ' ' . $userItem->lastname,
        'email' => $userItem->email,
        'image' => $userItem->image ? asset('storage/' . $userItem->image) : $defaultImage,
      ];
    };

    $data['board_users'] = $boardMembers->map(function ($userItem) use ($mapUserData) {
      $userData = $mapUserData($userItem);
      $userData['role'] = $userItem->role;
      return $userData;
    });

    $data['all_available_users'] = DB::table('users')
      ->select('id', 'username', 'firstname', 'lastname', 'email', 'image')
      ->where('isactive', '1')
      ->where('username', '!=', $currentUsername)
      ->where('idroles', '!=', 'admins')
      ->orderBy('firstname', 'asc')
      ->get()
      ->map($mapUserData);

    $data['available_users'] = $boardMembers
      ->filter(fn($userItem) => $userItem->username !== $currentUsername)
      ->map($mapUserData)
      ->values();

    $data['board_owner'] = $data['board']->user_create;
    $data['current_user_role'] = $isSuperAdmin ? 'admin' : ($currentUserBoardRole ? strtolower($currentUserBoardRole) : null);

    $archivedCardsQuery = $data['board']->cards()->where('cards.isactive', '0');
    if (!$isAdmin) {
      $archivedCardsQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)->where('card_user.isactive', '1');
      });
    }
    $data['archived_cards'] = $archivedCardsQuery->get();

    $data['archived_lists'] = $data['board']->lists()->where('lists.isactive', '0')->get();

    $data['movable_boards'] = Board::active()
      ->where('id', '!=', $id)
      ->where(function ($q) {
        $q->where('enable_mis', false)
          ->orWhereNull('enable_mis');
      })
      ->whereHas('users', function ($q) use ($userId) {
        $q->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })
      ->orderBy('title', 'asc')
      ->get(['id', 'title', 'user_create'])
      ->map(function ($b) use ($userId, $currentUsername) {
        $role = DB::table('board_user')
          ->where('board_id', $b->id)
          ->where('user_id', $userId)
          ->where('isactive', '1')
          ->value('role_in_board');
        $b->user_role = $b->user_create === $currentUsername ? 'owner' : strtolower($role ?? 'member');
        return $b;
      });

    return view($data['url'], $data);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update($data)
  {
    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_card') {
      return $this->moveCard(request(), $data);
    }

    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_card_to_board') {
      return $this->moveCardToBoard(request(), $data);
    }

    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_cards_to_board') {
      return $this->moveCardsToBoard(request(), $data);
    }

    if (request()->ajax() && request()->has('action') && request()->get('action') === 'copy_cards_to_board') {
      return $this->copyCardsToBoard(request(), $data);
    }

    if (request()->ajax() && request()->has('action') && request()->get('action') === 'move_list') {
      return $this->moveList(request(), $data);
    }

    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_board_title') {
      return $this->updateBoardTitle(request(), $data);
    }

    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_list_title') {
      return $this->updateListTitle(request(), $data);
    }

    if (request()->ajax() && request()->has('action') && request()->get('action') === 'update_card') {
      return $this->updateCard(request(), $data);
    }

    if (request()->ajax() && request()->has('title')) {
      return $this->updateBoard(request(), $data);
    }
  }

  /**
   * Archive a board
   */
  public function archive($data)
  {
    try {
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);
      $boardId = $data['idencrypt'];

      $boardQuery = Board::query();
      if (!$isSuperAdmin) {
        $boardQuery->whereHas('users', function ($query) use ($userId) {
          $query->where('user_id', $userId)
            ->where('board_user.isactive', '1')
            ->where('board_user.role_in_board', 'admin');
        });
      }
      $board = $boardQuery->findOrFail($boardId);

      $board->update([
        'isactive' => '0',
        'user_update' => $currentUsername,
      ]);

      $boardMemberIds = $this->getBoardAdminIds($boardId)->reject(fn($id) => $id == $userId);

      $userName = $user->firstname . ' ' . $user->lastname;
      $boardTitle = $board->title;

      foreach ($boardMemberIds as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'board_archived',
          $userName . ' mengarsipkan board "' . $boardTitle . '"',
          $board->id
        );
      }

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
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardId = $request->get('card_id');

    $cardQuery = Card::with([
      'list.board' => fn($q) => $q->select('id', 'title', 'enable_mis'),
      'users' => fn($query) => $query->select('users.id', 'firstname', 'lastname', 'email', 'image')
        ->wherePivot('isactive', '1'),
      'comments' => function ($query) {
        $query->select('id', 'card_id', 'user_id', 'content', 'original_message', 'user_create', 'created_at', 'updated_at', 'isactive')
          ->with([
            'user' => fn($q) => $q->select('id', 'username', 'firstname', 'lastname', 'email', 'image'),
            'replies.user' => fn($q) => $q->select('id', 'firstname', 'lastname', 'image'),
            'reactions.user' => fn($q) => $q->select('id', 'firstname', 'lastname')
          ])
          ->where('isactive', '1')
          ->orderBy('created_at', 'desc');
      },
      'attachments' => fn($q) => $q->select('id', 'card_id', 'filename', 'file_path', 'type', 'created_at', 'isactive')
        ->where('isactive', '1'),
      'customFields' => fn($query) => $query->select('id', 'card_id', 'name', 'type', 'value', 'created_at', 'isactive')
        ->where('isactive', '1')
        ->orderBy('created_at', 'asc'),
      'activities' => function ($query) use ($userId, $isSuperAdmin) {
        $query->select('id', 'card_id', 'user_id', 'action', 'description', 'data', 'user_create', 'created_at', 'isactive')
          ->with(['user' => fn($q) => $q->select('id', 'username', 'firstname', 'lastname', 'email', 'image')])
          ->where('isactive', '1');

        if (!$isSuperAdmin) {
          $query->where('user_id', $userId);
        }

        $query->orderBy('created_at', 'desc');
      },
    ]);

    if (!$isSuperAdmin) {
      $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)->where('board_user.isactive', '1');
      });
    }

    $card = $cardQuery->findOrFail($cardId);

    $userRole = $isSuperAdmin ? 'admin' : DB::table('board_user')
      ->where('board_id', $card->list->board_id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->value('role_in_board');

    $cardCreatorUser = User::select('id')->where('username', $card->user_create)->first();
    $cardCreatorUserId = $cardCreatorUser->id ?? null;
    $isCardCreator = ($userId == $cardCreatorUserId);
    $isAdmin = $isSuperAdmin || (strtolower($userRole) === 'admin');

    // Check if user is a card member
    $isCardMember = $card->users()->where('user_id', $userId)
      ->wherePivot('isactive', '1')
      ->exists();

    // Only card creator, board admin, and super admin can edit card details (title, description, due date)
    $canEdit = $isSuperAdmin || $isAdmin || $isCardCreator;

    // Card members, creators, admins, and super admins can manage attachments
    $canManageAttachments = $isSuperAdmin || $isAdmin || $isCardCreator || $isCardMember;

    $daysUntilDue = null;
    $priority = 'normal';
    $priorityColor = 'blue';
    $priorityText = 'NORMAL';

    if ($card->due_date) {
      $dueDate = \Carbon\Carbon::parse($card->due_date);
      $daysUntilDue = \Carbon\Carbon::now()->diffInDays($dueDate, false);

      // Overdue (sudah melewati deadline)
      if ($daysUntilDue < 0) {
        $priority = 'overdue';
        $priorityColor = 'black';
        $priorityText = 'OVERDUE';
      }
      // Urgent (kurang dari atau sama dengan 7 hari)
      elseif ($daysUntilDue <= 7) {
        $priority = 'urgent';
        $priorityColor = 'red';
        $priorityText = 'URGENT';
      }
    }

    $defaultImage = asset('assets/img/team-2.jpg');
    $currentUserId = $userId;

    return response()->json([
      'success' => true,
      'card' => [
        'id' => $card->id,
        'title' => $card->title,
        'description' => $card->description,
        'user_create' => $card->user_create,
        'user_create_id' => $cardCreatorUserId,
        'can_edit' => $canEdit,
        'can_manage_attachments' => $canManageAttachments,
        'is_admin' => $isAdmin,
        'is_creator' => $isCardCreator,
        'due_date' => $card->due_date?->format('Y-m-d'),
        'reminder_days_before' => $card->reminder_days_before,
        'created_at' => $card->created_at->format('Y-m-d'),
        'comments' => $card->comments->map(function ($comment) use ($defaultImage, $currentUserId) {
          return [
            'id' => $comment->id,
            'content' => NotificationsController::formatMentionsInContent($comment->content),
            'raw_content' => $comment->content,
            'original_message' => $comment->original_message,
            'created_at' => $comment->created_at,
            'updated_at' => $comment->updated_at,
            'is_edited' => $comment->created_at->ne($comment->updated_at),
            'user_create' => $comment->user_create,
            'user_id' => $comment->user_id,
            'user' => $comment->user ? [
              'id' => $comment->user->id,
              'name' => trim($comment->user->firstname . ' ' . $comment->user->lastname),
              'email' => $comment->user->email,
              'image' => $comment->user->image ? asset('storage/' . $comment->user->image) : $defaultImage
            ] : null,
            'replies' => $comment->replies->map(function ($reply) use ($defaultImage) {
              return [
                'id' => $reply->id,
                'content' => $reply->content,
                'created_at' => $reply->created_at,
                'updated_at' => $reply->updated_at,
                'is_edited' => $reply->created_at->ne($reply->updated_at),
                'user_id' => $reply->user_id,
                'user' => $reply->user ? [
                  'id' => $reply->user->id,
                  'name' => trim($reply->user->firstname . ' ' . $reply->user->lastname),
                  'image' => $reply->user->image ? asset('storage/' . $reply->user->image) : $defaultImage
                ] : null,
                'child_replies' => $this->mapChildReplies($reply->childReplies)
              ];
            }),
            'reactions' => $comment->reactions->groupBy('emoji')->map(function ($reactions, $emoji) use ($currentUserId) {
              return [
                'emoji' => $emoji,
                'count' => $reactions->count(),
                'user_reacted' => $reactions->contains('user_id', $currentUserId),
                'users' => $reactions->map(fn($reaction) => [
                  'id' => $reaction->user->id,
                  'name' => trim($reaction->user->firstname . ' ' . $reaction->user->lastname)
                ])
              ];
            })->values()
          ];
        }),
        'attachments' => $card->attachments->map(fn($att) => [
          'id' => $att->id,
          'path' => $att->type === 'link' ? $att->file_path : asset('storage/' . $att->file_path),
          'name' => $att->filename,
          'type' => $att->type,
          'displayText' => $att->filename,
          'created_at' => $att->created_at->format('Y-m-d H:i'),
        ]),
        'custom_fields' => $card->customFields->map(fn($field) => [
          'id' => $field->id,
          'name' => $field->name,
          'type' => $field->type,
          'value' => $field->value,
          'created_at' => $field->created_at->format('Y-m-d H:i'),
        ])->values(),
        'activities' => $card->activities
          ->groupBy(fn($activity) => $activity->action . '|' . $activity->description . '|' . $activity->created_at->timestamp . '|' . $activity->user_create)
          ->map(function ($group) use ($defaultImage) {
            $activity = $group->first();
            $data = $activity->data ?? '{}';
            if (is_string($data)) {
              $data = json_decode($data, true) ?? [];
            }

            return [
              'id' => $activity->id,
              'action' => $activity->action,
              'description' => \App\Helpers\NotificationHelper::formatDescriptionWithoutRemovingActor($activity->description),
              'data' => $data,
              'created_at' => $activity->created_at,
              'user_create' => $activity->user_create,
              'user' => $activity->actor ? [
                'id' => $activity->actor->id,
                'name' => trim($activity->actor->firstname . ' ' . $activity->actor->lastname),
                'email' => $activity->actor->email,
                'image' => $activity->actor->image ? asset('storage/' . $activity->actor->image) : $defaultImage
              ] : null
            ];
          })->values(),
        'members' => $card->users->map(fn($user) => [
          'id' => $user->id,
          'name' => trim($user->firstname . ' ' . $user->lastname),
          'email' => $user->email,
          'image' => $user->image ? asset('storage/' . $user->image) : asset('storage/noimage.png')
        ]),
        'list_title' => $card->list->title,
        'board_id' => $card->list->board->id,
        'board_title' => $card->list->board->title,
        'enable_mis' => $card->list->board->enable_mis ?? false,
        'priority' => $priority,
        'priority_color' => $priorityColor,
        'priority_text' => $priorityText,
        'days_until_due' => $daysUntilDue
      ]
    ]);
  }

  /**
   * Create a new list for the board
   */
  public function createList(Request $request)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);

    $request->validate([
      'list_title' => 'required|string|max:255',
      'board_id' => 'required|integer|exists:boards,id',
    ], [
      'list_title.required' => 'Judul list wajib diisi.',
      'list_title.max' => 'Judul list tidak boleh lebih dari 255 karakter.',
      'board_id.required' => 'Board ID wajib diisi.',
      'board_id.exists' => 'Board tidak ditemukan.',
    ]);

    $boardId = $request->get('board_id');
    $listTitle = $request->get('list_title');

    if (!$isSuperAdmin) {
      $userRole = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');

      if (!$userRole || strtolower($userRole) !== 'admin') {
        return response()->json([
          'success' => false,
          'message' => 'Only board admins can create lists'
        ], 403);
      }
    }

    $nextPosition = BoardList::where('board_id', $boardId)
      ->where('isactive', '1')
      ->max('position') + 1;

    $list = BoardList::create([
      'board_id' => $boardId,
      'title' => $listTitle,
      'position' => $nextPosition,
      'isactive' => '1',
      'user_create' => $currentUsername,
      'user_update' => $currentUsername,
    ]);

    $boardMemberIds = $this->getBoardAdminIds($boardId)->reject(fn($id) => $id == $userId);

    $userName = $user->firstname . ' ' . $user->lastname;
    $notificationMessage = $userName . ' membuat list "' . $list->title . '"';

    foreach ($boardMemberIds as $memberId) {
      NotificationsController::createNotification(
        $memberId,
        'list_created',
        $notificationMessage,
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
   * Copy (duplicate) a list with optional cards
   */
  public function copyList(Request $request)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;

    try {
      $request->validate([
        'list_id' => 'required|integer|exists:lists,id',
        'title' => 'required|string|max:255',
        'with_cards' => 'nullable|boolean',
        'target_board_id' => 'nullable|integer|exists:boards,id',
      ]);

      $sourceList = BoardList::where('id', $request->list_id)
        ->where('isactive', '1')
        ->firstOrFail();

      $sourceBoardId = $sourceList->board_id;
      $targetBoardId = $request->input('target_board_id', $sourceBoardId);
      $isSuperAdmin = $this->isSuperAdmin($user);

      // Check access to source board
      if (!$isSuperAdmin) {
        $sourceRole = DB::table('board_user')
          ->where('board_id', $sourceBoardId)
          ->where('user_id', $userId)
          ->where('isactive', '1')
          ->value('role_in_board');

        if (!$sourceRole) {
          return response()->json([
            'success' => false,
            'message' => 'Anda tidak memiliki akses ke board sumber'
          ], 403);
        }
      }

      // Check access to target board if different
      if ($targetBoardId != $sourceBoardId && !$isSuperAdmin) {
        $targetRole = DB::table('board_user')
          ->where('board_id', $targetBoardId)
          ->where('user_id', $userId)
          ->where('isactive', '1')
          ->value('role_in_board');

        if (!$targetRole) {
          return response()->json([
            'success' => false,
            'message' => 'Anda tidak memiliki akses ke board tujuan'
          ], 403);
        }
      }

      // Create the new list at the end of target board
      $nextPosition = BoardList::where('board_id', $targetBoardId)
        ->where('isactive', '1')
        ->max('position') + 1;

      $newList = BoardList::create([
        'board_id' => $targetBoardId,
        'title' => $request->title,
        'position' => $nextPosition,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      $copiedCardCount = 0;

      // Copy cards if requested
      if ($request->input('with_cards', true)) {
        $sourceCards = Card::where('list_id', $sourceList->id)
          ->where('isactive', '1')
          ->orderBy('position', 'asc')
          ->get();

        foreach ($sourceCards as $card) {
          $newCard = Card::create([
            'list_id' => $newList->id,
            'title' => $card->title,
            'description' => $card->description,
            'due_date' => $card->due_date,
            'position' => $card->position,
            'user_id' => $card->user_id,
            'isactive' => '1',
            'user_create' => $currentUsername,
            'user_update' => $currentUsername,
          ]);

          // Copy card members
          $cardMembers = DB::table('card_user')
            ->where('card_id', $card->id)
            ->get();

          foreach ($cardMembers as $member) {
            DB::table('card_user')->insert([
              'card_id' => $newCard->id,
              'user_id' => $member->user_id,
              'created_at' => now(),
              'updated_at' => now(),
            ]);
          }

          // Copy custom fields
          $customFields = CustomField::where('card_id', $card->id)
            ->where('isactive', '1')
            ->get();

          foreach ($customFields as $field) {
            CustomField::create([
              'card_id' => $newCard->id,
              'name' => $field->name,
              'type' => $field->type,
              'value' => $field->value,
              'isactive' => '1',
              'user_create' => $currentUsername,
              'user_update' => $currentUsername,
            ]);
          }

          $copiedCardCount++;
        }
      }

      $targetBoard = Board::findOrFail($targetBoardId);

      // Log activity
      Activity::create([
        'user_id' => $userId,
        'user_create' => $currentUsername,
        'board_id' => $targetBoardId,
        'action' => 'list_created',
        'field_name' => 'List',
        'new_value' => $newList->title,
        'description' => $user->firstname . ' ' . $user->lastname . ' menyalin list "' . $sourceList->title . '" menjadi "' . $newList->title . '"' . ($targetBoardId != $sourceBoardId ? ' ke board "' . $targetBoard->title . '"' : ''),
        'isactive' => '1'
      ]);

      $message = 'List "' . $sourceList->title . '" berhasil disalin';
      if ($copiedCardCount > 0) {
        $message .= ' dengan ' . $copiedCardCount . ' card';
      }
      if ($targetBoardId != $sourceBoardId) {
        $message .= ' ke board "' . $targetBoard->title . '"';
      }

      return response()->json([
        'success' => true,
        'message' => $message,
        'list' => [
          'id' => $newList->id,
          'title' => $newList->title,
          'position' => $newList->position,
          'cards_copied' => $copiedCardCount,
        ],
      ]);
    } catch (\Exception $e) {
      Log::error('Error copying list: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Gagal menyalin list: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Create a new board
   */
  public function createBoard(Request $request)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;

    try {
      $request->validate([
        'title' => 'required|string|max:150',
        'background' => 'nullable|string',
        'background_type' => 'required|string|in:color,image',
        'custom_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'member_ids' => 'nullable|string',
      ], [
        'title.required' => 'Judul board wajib diisi.',
        'title.max' => 'Judul board tidak boleh lebih dari 150 karakter.',
        'background_type.required' => 'Silakan pilih jenis latar belakang.',
        'custom_image.image' => 'File harus berupa gambar.',
        'custom_image.mimes' => 'Format gambar harus JPEG, PNG, JPG, GIF, atau WEBP.',
        'custom_image.max' => 'Ukuran gambar maksimal 5MB.',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    try {
      $backgroundType = $request->get('background_type');
      $imagePath = $request->get('background');

      if ($backgroundType === 'image' && $request->hasFile('custom_image')) {
        $image = $request->file('custom_image');
        $imageName = 'board_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $imagePath = $image->storeAs('boards', $imageName, 'public');
      }

      $board = Board::create([
        'title' => $request->get('title'),
        'image_path' => $imagePath,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      $board->users()->attach($userId, [
        'role_in_board' => 'admin',
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      $memberIds = $request->get('member_ids');
      if (!empty($memberIds)) {
        $memberIdArray = array_map('intval', array_filter(explode(',', $memberIds)));

        if (!empty($memberIdArray)) {
          $validMembers = User::select('id', 'firstname', 'lastname')
            ->whereIn('id', $memberIdArray)
            ->where('isactive', '1')
            ->get();

          $userName = $user->firstname . ' ' . $user->lastname;
          $notificationMessage = $userName . ' menambahkan Anda sebagai anggota ke dalam board "' . $board->title . '"';
          $attachData = [];

          foreach ($validMembers as $member) {
            $attachData[$member->id] = [
              'role_in_board' => 'member',
              'isactive' => '1',
              'user_create' => $currentUsername,
              'user_update' => $currentUsername,
            ];

            NotificationsController::createNotification(
              $member->id,
              'user_added',
              $notificationMessage,
              $board->id
            );
          }

          if (!empty($attachData)) {
            $board->users()->attach($attachData);
          }
        }
      }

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
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $boardId = $data['idencrypt'];

    try {
      $request->validate([
        'title' => 'required|string|max:150',
        'background' => 'nullable|string',
        'background_type' => 'required|string|in:color,image',
        'custom_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'member_ids' => 'nullable|string',
      ], [
        'title.required' => 'Judul board wajib diisi.',
        'title.max' => 'Judul board tidak boleh lebih dari 150 karakter.',
        'background_type.required' => 'Silakan pilih jenis latar belakang.',
        'custom_image.image' => 'File harus berupa gambar.',
        'custom_image.mimes' => 'Format gambar harus JPEG, PNG, JPG, GIF, atau WEBP.',
        'custom_image.max' => 'Ukuran gambar maksimal 5MB.',
      ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
      return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $e->errors()
      ], 422);
    }

    try {
      $boardQuery = Board::query();
      if (!$isSuperAdmin) {
        $boardQuery->whereHas('users', fn($query) => $query->where('user_id', $userId)
          ->where('board_user.isactive', '1')
          ->where('board_user.role_in_board', 'admin'));
      }
      $board = $boardQuery->findOrFail($boardId);

      $backgroundType = $request->get('background_type');
      $imagePath = $board->image_path;

      $deleteOldImage = function ($path) {
        if ($path && !str_starts_with($path, '#')) {
          $oldImagePath = public_path('storage/' . $path);
          if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
          }
        }
      };

      if ($backgroundType === 'image' && $request->hasFile('custom_image')) {
        $deleteOldImage($board->image_path);
        $image = $request->file('custom_image');
        $imageName = 'board_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $imagePath = $image->storeAs('boards', $imageName, 'public');
      } elseif ($backgroundType === 'color') {
        $deleteOldImage($board->image_path);
        $imagePath = $request->get('background');
      }

      $board->update([
        'title' => $request->get('title'),
        'image_path' => $imagePath,
        'user_update' => $currentUsername,
      ]);

      $memberIds = $request->get('member_ids');
      if ($memberIds !== null) {
        $newMemberIdArray = !empty($memberIds)
          ? array_map('intval', array_filter(explode(',', $memberIds)))
          : [];

        $currentMembers = $board->users()
          ->wherePivot('role_in_board', 'member')
          ->wherePivot('isactive', '1')
          ->pluck('user_id')
          ->toArray();

        $membersToAdd = array_diff($newMemberIdArray, $currentMembers);
        $membersToRemove = array_diff($currentMembers, $newMemberIdArray);

        // Protect board owner from being removed
        $ownerUser = User::where('username', $board->user_create)->first();
        if ($ownerUser) {
          $membersToRemove = array_diff($membersToRemove, [$ownerUser->id]);
        }

        if (!empty($membersToAdd)) {
          $validMembers = User::select('id')
            ->whereIn('id', $membersToAdd)
            ->where('isactive', '1')
            ->pluck('id');

          $userName = $user->firstname . ' ' . $user->lastname;
          $addMessage = $userName . ' menambahkan Anda sebagai anggota ke dalam board "' . $board->title . '"';
          $attachData = [];

          foreach ($validMembers as $memberId) {
            $attachData[$memberId] = [
              'role_in_board' => 'member',
              'isactive' => '1',
              'user_create' => $currentUsername,
              'user_update' => $currentUsername,
            ];

            NotificationsController::createNotification(
              $memberId,
              'user_added',
              $addMessage,
              $board->id
            );
          }

          if (!empty($attachData)) {
            $board->users()->attach($attachData);
          }
        }

        if (!empty($membersToRemove)) {
          $userName = $user->firstname . ' ' . $user->lastname;
          $removeMessage = $userName . ' menghapus Anda dari board "' . $board->title . '"';

          foreach ($membersToRemove as $memberId) {
            $board->users()->updateExistingPivot($memberId, [
              'isactive' => '0',
              'user_update' => $currentUsername,
            ]);

            NotificationsController::createNotification(
              $memberId,
              'user_removed',
              $removeMessage,
              $board->id
            );
          }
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
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);

    try {
      $request->validate([
        'list_id' => 'required|integer|exists:lists,id',
        'title' => 'required|string|max:150',
        'description' => [
          'required',
          function ($attribute, $value, $fail) {
            if (empty(trim(strip_tags($value)))) {
              $fail('Deskripsi wajib diisi.');
            }
          }
        ],
        'due_date' => 'required|date',
        'member_ids' => 'nullable|string',
        'attachments.*' => 'file|max:10240',
        'attachment_links.*' => 'nullable|max:500',
        'custom_fields' => 'nullable|json',
      ], [
        'list_id.required' => 'List ID wajib diisi.',
        'list_id.exists' => 'List tidak ditemukan.',
        'title.required' => 'Judul card wajib diisi.',
        'title.max' => 'Judul card tidak boleh lebih dari 150 karakter.',
        'description.required' => 'Deskripsi wajib diisi.',
        'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
        'due_date.date' => 'Format tanggal tidak valid.',
        'attachments.*.file' => 'Lampiran harus berupa file yang valid.',
        'attachments.*.max' => 'Ukuran file tidak boleh lebih dari 10MB.',
        'attachment_links.*.max' => 'Lampiran link tidak boleh lebih dari 500 karakter.',
        'custom_fields.json' => 'Format field kustom tidak valid.',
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

      $listQuery = BoardList::query();
      if (!$isSuperAdmin) {
        $listQuery->whereHas('board.users', fn($query) => $query->where('user_id', $userId)
          ->where('board_user.isactive', '1'));
      }
      $list = $listQuery->findOrFail($listId);

      $nextPosition = Card::where('list_id', $listId)
        ->where('isactive', '1')
        ->max('position') + 1;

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

      $attachmentsData = [];
      if ($request->hasFile('attachments')) {
        foreach ($request->file('attachments') as $uploadedFile) {
          $attachmentsData[] = [
            'card_id' => $card->id,
            'filename' => $uploadedFile->getClientOriginalName(),
            'file_path' => $uploadedFile->store('attachments', 'public'),
            'type' => $uploadedFile->getMimeType(),
            'isactive' => '1',
            'user_create' => $currentUsername,
            'user_update' => $currentUsername,
            'created_at' => now(),
            'updated_at' => now(),
          ];
        }
      }

      if ($request->has('attachment_links')) {
        foreach ($request->input('attachment_links') as $linkJson) {
          $linkObj = json_decode($linkJson, true);
          $link = $linkObj['link'] ?? '';
          $displayText = $linkObj['displayText'] ?? $link;
          if (filter_var($link, FILTER_VALIDATE_URL)) {
            $attachmentsData[] = [
              'card_id' => $card->id,
              'filename' => $displayText,
              'file_path' => $link,
              'type' => 'link',
              'isactive' => '1',
              'user_create' => $currentUsername,
              'user_update' => $currentUsername,
              'created_at' => now(),
              'updated_at' => now(),
            ];
          }
        }
      }

      if (!empty($attachmentsData)) {
        Attachment::insert($attachmentsData);
      }

      $memberIds = $request->get('member_ids');
      $memberIdArray = !empty($memberIds)
        ? array_map('intval', array_filter(explode(',', $memberIds)))
        : [];

      if (!in_array($userId, $memberIdArray)) {
        $memberIdArray[] = $userId;
      }

      if (!empty($memberIdArray)) {
        $validMembers = User::select('id', 'firstname', 'lastname')
          ->whereIn('id', $memberIdArray)
          ->where('isactive', '1')
          ->whereHas('boards', fn($query) => $query->where('board_id', $list->board_id)
            ->where('board_user.isactive', '1'))
          ->get()
          ->keyBy('id');

        $attachData = [];
        foreach ($memberIdArray as $memberId) {
          if ($validMembers->has($memberId)) {
            $attachData[$memberId] = [
              'isactive' => '1',
              'user_create' => $currentUsername,
              'user_update' => $currentUsername,
            ];

            if ($memberId != $userId) {
              $member = $validMembers[$memberId];
              $memberName = $member->firstname . ' ' . $member->lastname;
              NotificationsController::createNotification(
                $memberId,
                'member_added',
                $memberName . ' telah ditambahkan pada card ini',
                $list->board_id,
                $card->id,
                [
                  'member_id' => $memberId,
                  'member_name' => $memberName,
                  'added_by' => $currentUsername
                ]
              );
            }
          }
        }

        if (!empty($attachData)) {
          $card->users()->attach($attachData);
        }
      }

      if ($request->has('custom_fields')) {
        $customFields = json_decode($request->input('custom_fields'), true);
        if (is_array($customFields) && !empty($customFields)) {
          $customFieldsData = [];
          foreach ($customFields as $field) {
            if (isset($field['name']) && isset($field['type'])) {
              $customFieldsData[] = [
                'card_id' => $card->id,
                'name' => $field['name'],
                'type' => $field['type'],
                'value' => $field['value'] ?? '',
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => $currentUsername,
                'created_at' => now(),
                'updated_at' => now(),
              ];
            }
          }
          if (!empty($customFieldsData)) {
            CustomField::insert($customFieldsData);
          }
        }
      }

      $boardId = $list->board_id;
      $usersToNotify = $this->getUsersToNotify($card);
      $cardTitle = 'membuat card "' . $card->title . '"';

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_created',
          $cardTitle,
          $boardId,
          $card->id
        );
      }

      $borderColor = 'blue';
      if ($card->due_date) {
        $daysUntilDue = \Carbon\Carbon::now()->diffInDays($card->due_date, false);
        // Overdue (deadline sudah lewat) - hitam
        if ($daysUntilDue < 0) {
          $borderColor = 'black';
        }
        // Urgent (kurang dari 7 hari) - merah
        elseif ($daysUntilDue <= 7) {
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
          'due_date_formatted' => $card->due_date?->format('d M y'),
          'comments_count' => 0,
          'attachments_count' => count($attachmentsData),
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
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);
      $boardId = $request->get('board_id');
      $newTitle = $request->get('title');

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

    $boardQuery = Board::query();
    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    $board = $boardQuery->findOrFail($boardId);

    $isAdmin = $isSuperAdmin;
    if (!$isSuperAdmin) {
      $userRole = DB::table('board_user')
        ->where('board_id', $boardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');

      $isAdmin = $userRole && strtolower($userRole) === 'admin';
    }

    if (!$isAdmin) {
      return response()->json([
        'success' => false,
        'message' => 'Only board admins can edit board title'
      ], 403);
    }

    $oldTitle = $board->title;

    $board->update([
      'title' => $newTitle,
      'user_update' => $currentUsername,
    ]);

    $boardMemberIds = $this->getBoardAdminIds($boardId)->reject(fn($id) => $id == $userId);

    foreach ($boardMemberIds as $memberId) {
      NotificationsController::createNotification(
        $memberId,
        'board_updated',
        "memperbarui judul board dari \"{$oldTitle}\" menjadi \"{$newTitle}\"",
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
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);
      $listId = $request->get('list_id');
      $newTitle = $request->get('title');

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

    $listQuery = BoardList::query();

    if (!$isSuperAdmin) {
      $listQuery->whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $list = $listQuery->findOrFail($listId);

    $isAdmin = $isSuperAdmin;

    if (!$isSuperAdmin) {
      $userRole = DB::table('board_user')
        ->where('board_id', $list->board_id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');

      $isAdmin = $userRole && strtolower($userRole) === 'admin';
    }

    if (!$isAdmin) {
      return response()->json([
        'success' => false,
        'message' => 'Only board admins can edit list titles'
      ], 403);
    }

    $oldTitle = $list->title;

    $list->update([
      'title' => $newTitle,
      'user_update' => $currentUsername,
    ]);

    $boardMemberIds = $this->getBoardAdminIds($list->board_id)->reject(fn($id) => $id == $userId);

    foreach ($boardMemberIds as $memberId) {
      NotificationsController::createNotification(
        $memberId,
        'list_updated',
        "memperbarui judul list dari \"{$oldTitle}\" menjadi \"{$newTitle}\"",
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
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardId = $request->get('card_id');
    $field = $request->get('field');
    $value = $request->get('value');

    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'field' => 'required|string|in:title,description,due_date,members,attachments,custom_fields',
      'value' => 'nullable',
    ]);

    try {
      $cardQuery = Card::query();
      if (!$isSuperAdmin) {
        $cardQuery->whereHas('list.board.users', fn($query) => $query->where('user_id', $userId)
          ->where('board_user.isactive', '1'));
      }
      $card = $cardQuery->findOrFail($cardId);

      $oldValue = in_array($field, ['title', 'description', 'due_date']) ? $card->{$field} : null;

      switch ($field) {
        case 'title':
          $request->validate(['value' => 'required|string|max:150']);
          $card->update(['title' => $value, 'user_update' => $currentUsername]);
          break;

        case 'description':
          $card->update(['description' => $value, 'user_update' => $currentUsername]);
          break;

        case 'due_date':
          $card->update(['due_date' => $value ?: null, 'user_update' => $currentUsername]);
          break;

        case 'members':
          $currentMembers = $card->users()->pluck('users.id')->toArray();
          $card->users()->detach();

          if (!empty($value)) {
            $memberIdArray = array_map('intval', array_filter(explode(',', $value)));
            $boardId = $card->list->board_id;

            $memberQuery = User::select('id', 'firstname', 'lastname')
              ->whereIn('id', $memberIdArray)
              ->where('isactive', '1');

            if (!$isSuperAdmin) {
              $memberQuery->whereHas('boards', fn($query) => $query->where('board_id', $boardId)
                ->where('board_user.isactive', '1'));
            }

            $validMembers = $memberQuery->get()->keyBy('id');
            $attachData = [];
            $newMemberIds = [];

            foreach ($memberIdArray as $memberId) {
              if ($validMembers->has($memberId)) {
                $attachData[$memberId] = [
                  'isactive' => '1',
                  'user_create' => $currentUsername,
                  'user_update' => $currentUsername,
                ];
                $newMemberIds[] = $memberId;

                if (!in_array($memberId, $currentMembers)) {
                  $member = $validMembers[$memberId];
                  $memberFullName = "{$member->firstname} {$member->lastname}";

                  // Create notification for the member being added
                  NotificationsController::createNotification(
                    $memberId,
                    'member_added',
                    "menambahkan \"{$memberFullName}\" pada card ini",
                    $boardId,
                    $card->id,
                    ['member_id' => $memberId, 'member_name' => $memberFullName, 'added_by' => $currentUsername]
                  );

                  // Create activity log entry for the card's activity feed
                  Activity::create([
                    'user_id' => $userId,
                    'board_id' => $boardId,
                    'card_id' => $card->id,
                    'action' => 'member_added',
                    'description' => "telah menambahkan \"{$memberFullName}\" sebagai anggota pada kartu ini",
                    'data' => json_encode(['member_id' => $memberId, 'member_name' => $memberFullName, 'added_by' => $currentUsername]),
                    'is_read' => false,
                    'isactive' => '1',
                    'user_create' => $currentUsername,
                    'user_update' => '',
                  ]);
                }
              }
            }

            if (!empty($attachData)) {
              $card->users()->attach($attachData);
            }

            $removedMembers = array_diff($currentMembers, $newMemberIds);
            if (!empty($removedMembers)) {
              $removedUsers = User::select('id', 'firstname', 'lastname')
                ->whereIn('id', $removedMembers)
                ->get();

              foreach ($removedUsers as $removedUser) {
                $removedMemberName = "{$removedUser->firstname} {$removedUser->lastname}";

                // Create notification for the member being removed
                NotificationsController::createNotification(
                  $removedUser->id,
                  'member_removed',
                  "menghapus \"{$removedMemberName}\" dari card ini",
                  $boardId,
                  $card->id,
                  ['member_id' => $removedUser->id, 'member_name' => $removedMemberName, 'removed_by' => $currentUsername]
                );

                // Create activity log entry for the card's activity feed
                Activity::create([
                  'user_id' => $userId,
                  'board_id' => $boardId,
                  'card_id' => $card->id,
                  'action' => 'member_removed',
                  'description' => "telah menghapus \"{$removedMemberName}\" dari kartu ini",
                  'data' => json_encode(['member_id' => $removedUser->id, 'member_name' => $removedMemberName, 'removed_by' => $currentUsername]),
                  'is_read' => false,
                  'isactive' => '1',
                  'user_create' => $currentUsername,
                  'user_update' => '',
                ]);
              }
            }
          } else {
            $removedUsers = User::select('id', 'firstname', 'lastname')
              ->whereIn('id', $currentMembers)
              ->get();

            foreach ($removedUsers as $removedUser) {
              $removedMemberName = "{$removedUser->firstname} {$removedUser->lastname}";

              // Create notification for the member being removed
              NotificationsController::createNotification(
                $removedUser->id,
                'member_removed',
                "menghapus \"{$removedMemberName}\" dari card ini",
                $card->list->board_id,
                $card->id,
                ['member_id' => $removedUser->id, 'member_name' => $removedMemberName, 'removed_by' => $currentUsername]
              );

              // Create activity log entry for the card's activity feed
              Activity::create([
                'user_id' => $userId,
                'board_id' => $card->list->board_id,
                'card_id' => $card->id,
                'action' => 'member_removed',
                'description' => "telah menghapus \"{$removedMemberName}\" dari kartu ini",
                'data' => json_encode(['member_id' => $removedUser->id, 'member_name' => $removedMemberName, 'removed_by' => $currentUsername]),
                'is_read' => false,
                'isactive' => '1',
                'user_create' => $currentUsername,
                'user_update' => '',
              ]);
            }
          }
          break;

        case 'attachments':
          // Check if user has permission to manage attachments
          $cardCreatorUser = User::select('id')->where('username', $card->user_create)->first();
          $isCardCreator = $userId == ($cardCreatorUser->id ?? null);

          $userRole = DB::table('board_user')
            ->where('board_id', $card->list->board_id)
            ->where('user_id', $userId)
            ->where('isactive', '1')
            ->value('role_in_board');
          $isAdmin = $isSuperAdmin || (strtolower($userRole) === 'admin');

          $isCardMember = $card->users()->where('user_id', $userId)
            ->wherePivot('isactive', '1')
            ->exists();

          $canManageAttachments = $isSuperAdmin || $isAdmin || $isCardCreator || $isCardMember;

          if (!$canManageAttachments) {
            return response()->json([
              'success' => false,
              'message' => 'Only card members, card creator, or board admins can manage attachments'
            ], 403);
          }

          $existingAttachments = $card->attachments()
            ->where('isactive', '1')
            ->get()
            ->keyBy('id');

          $processedIds = [];
          $boardId = $card->list->board_id;

          if (is_array($value)) {
            foreach ($value as $att) {
              if (!isset($att['id']) && !isset($att['link']) && !isset($att['path'])) {
                continue;
              }

              if (isset($att['id']) && $att['id']) {
                $attachmentId = $att['id'];
                $processedIds[] = $attachmentId;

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
              } elseif (isset($att['link']) || (isset($att['type']) && $att['type'] === 'link' && isset($att['path']))) {
                $linkUrl = $att['link'] ?? $att['path'];

                $duplicateLink = $card->attachments()
                  ->where('file_path', $linkUrl)
                  ->where('type', 'link')
                  ->where('isactive', '1')
                  ->first();

                if ($duplicateLink) {
                  return response()->json([
                    'success' => false,
                    'message' => 'Tautan sudah ada pada kartu ini.',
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

                $usersToNotify = $this->getUsersToNotify($card);

                $cardTitle = $card->title;
                foreach ($usersToNotify as $memberId) {
                  NotificationsController::createNotification(
                    $memberId,
                    'attachment_added',
                    "menambahkan tautan \"{$newAttachment->filename}\" ke card \"{$cardTitle}\"",
                    $boardId,
                    $card->id
                  );
                }
              }
            }
          }

          foreach ($existingAttachments as $id => $attachment) {
            if (!in_array($id, $processedIds)) {
              if ($attachment->type !== 'link' && $attachment->file_path) {
                $filePath = public_path($attachment->file_path);
                if (file_exists($filePath)) {
                  unlink($filePath);
                }
              }

              $usersToNotify = $this->getUsersToNotify($card);

              $cardTitle = $card->title;
              foreach ($usersToNotify as $memberId) {
                NotificationsController::createNotification(
                  $memberId,
                  'attachment_removed',
                  "menghapus lampiran \"{$attachment->filename}\" dari card \"{$cardTitle}\"",
                  $boardId,
                  $card->id
                );
              }

              $attachment->delete();
            }
          }
          break;

        case 'custom_fields':
          if (!is_array($value)) {
            return response()->json([
              'success' => false,
              'message' => 'Custom fields must be an array',
            ], 400);
          }

          $existingCustomFields = $card->customFields()
            ->where('isactive', '1')
            ->get()
            ->keyBy('id');

          $processedIds = [];

          foreach ($value as $field) {
            if (!isset($field['name']) || !isset($field['type'])) {
              continue;
            }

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
            } else {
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

      if ($field !== 'members') {
        $boardId = $card->list->board_id;
        $usersToNotify = $this->getUsersToNotify($card);

        $cardTitle = $card->title;
        $description = match ($field) {
          'title' => "mengubah judul card dari \"{$oldValue}\" menjadi \"{$value}\"",
          'description' => "mengubah deskripsi \"{$cardTitle}\"",
          'due_date' => $value
            ? "mengubah deadline card \"{$cardTitle}\" menjadi " . date('M d, Y', strtotime($value))
            : "menghapus deadline dari card \"{$cardTitle}\"",
          'custom_fields' => "memperbarui field kustom pada card \"{$cardTitle}\"",
          'attachments' => "memperbarui lampiran pada card \"{$cardTitle}\"",
          default => "memperbarui card \"{$cardTitle}\" ({$field})",
        };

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

      $response = [
        'success' => true,
        'message' => 'Card updated successfully',
        'field' => $field,
        'value' => $value,
      ];

      // Return fresh attachments from DB after attachment update
      if ($field === 'attachments') {
        $response['attachments'] = $card->attachments()
          ->where('isactive', '1')
          ->orderBy('created_at', 'asc')
          ->get()
          ->map(function ($att) {
            return [
              'id' => $att->id,
              'filename' => $att->filename,
              'file_path' => $att->type === 'link' ? $att->file_path : asset('storage/' . $att->file_path),
              'type' => $att->type,
              'created_at' => $att->created_at?->toISOString(),
            ];
          });
      }

      return response()->json($response);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error updating card: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Get custom field name suggestions from history (filtered by current user)
   */
  public function getCustomFieldSuggestions(Request $request)
  {
    try {
      $query = $request->get('query', '');
      $currentUsername = session('username');

      // Get distinct custom field names created by current user, ordered by most used
      $suggestions = CustomField::select('name', \DB::raw('COUNT(*) as count'))
        ->where('isactive', '1')
        ->where('user_create', $currentUsername) // Filter by current user only
        ->when($query, function ($q) use ($query) {
          $q->where('name', 'LIKE', '%' . $query . '%');
        })
        ->groupBy('name')
        ->orderByRaw('COUNT(*) DESC')
        ->limit(10)
        ->get()
        ->map(function ($item) {
          return [
            'name' => $item->name,
            'count' => $item->count
          ];
        })
        ->toArray();

      return response()->json([
        'success' => true,
        'suggestions' => $suggestions
      ]);
    } catch (\Exception $e) {
      Log::error('Error getting custom field suggestions: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'suggestions' => []
      ], 500);
    }
  }

  /**
   * Create a new custom field for a card
   */
  public function storeCustomField(Request $request)
  {

    try {
      $validated = $request->validate([
        'card_id' => 'required|exists:cards,id',
        'name' => 'required|string|max:255',
        'type' => 'required|in:text,number,date',
        'value' => 'nullable|string',
        'skip_notification' => 'nullable|boolean'
      ]);

      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);

      $cardQuery = Card::query();

      if (!$isSuperAdmin) {
        $cardQuery->whereHas('list.board.users', function ($query) use ($currentUsername) {
          $query->where('username', $currentUsername)
            ->where('board_user.isactive', '1');
        });
      }

      $card = $cardQuery->findOrFail($validated['card_id']);

      $customField = new CustomField();
      $customField->card_id = $validated['card_id'];
      $customField->name = $validated['name'];
      $customField->type = $validated['type'];
      $customField->value = $validated['value'] ?? '';
      $customField->isactive = '1';
      $customField->user_create = $currentUsername;
      $customField->user_update = $currentUsername;
      $customField->save();

      $skipNotification = $validated['skip_notification'] ?? false;

      if (!$skipNotification) {
        $boardId = $card->list->board_id;
        $usersToNotify = $this->getUsersToNotify($card);

        foreach ($usersToNotify as $memberId) {
          NotificationsController::createNotification(
            $memberId,
            'card_updated',
            'menambahkan field kustom "' . $validated['name'] . '" pada card "' . $card->title . '"',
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
      $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'type' => 'sometimes|in:text,number,date',
        'value' => 'nullable|string'
      ]);

      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);

      $customFieldQuery = CustomField::query();
      if (!$isSuperAdmin) {
        $customFieldQuery->whereHas('card.list.board.users', function ($query) use ($currentUsername) {
          $query->where('username', $currentUsername)
            ->where('board_user.isactive', '1');
        });
      }
      $customField = $customFieldQuery->findOrFail($fieldId);

      $card = Card::with('list.board')->findOrFail($customField->card_id);
      $boardId = $card->list->board_id;
      $oldFieldName = $customField->name;

      if (isset($validated['name'])) {
        $customField->name = $validated['name'];
      }
      if (isset($validated['type'])) {
        $customField->type = $validated['type'];
        $customField->value = '';
      }
      if (isset($validated['value'])) {
        $customField->value = $validated['value'];
      }

      $customField->user_update = $currentUsername;
      $customField->save();

      $usersToNotify = $this->getUsersToNotify($card);

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_updated',
          'memperbarui field kustom "' . $oldFieldName . '" pada card "' . $card->title . '"',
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
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);

      $customFieldQuery = CustomField::query();
      if (!$isSuperAdmin) {
        $customFieldQuery->whereHas('card.list.board.users', function ($query) use ($currentUsername) {
          $query->where('username', $currentUsername)
            ->where('board_user.isactive', '1');
        });
      }
      $customField = $customFieldQuery->findOrFail($fieldId);

      $card = Card::with('list.board')->findOrFail($customField->card_id);
      $fieldName = $customField->name;
      $boardId = $card->list->board_id;

      $customField->isactive = '0';
      $customField->user_update = $currentUsername;
      $customField->save();

      $usersToNotify = $this->getUsersToNotify($card);

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_updated',
          'menghapus field kustom "' . $fieldName . '" dari card "' . $card->title . '"',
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
      $request->validate([
        'attachment' => 'required|file|max:10240',
        'card_id' => 'required|integer|exists:cards,id',
      ]);

      $file = $request->file('attachment');
      $cardId = $request->input('card_id');
      $currentUsername = session('username');
      $filename = $file->getClientOriginalName();

      $user = User::find($currentUsername);
      if (!$user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found',
        ], 403);
      }

      $userId = $user->id;
      $isSuperAdmin = $this->isSuperAdmin($user);

      $cardQuery = Card::with('users');
      if (!$isSuperAdmin) {
        $cardQuery->whereHas('list.board.users', fn($query) => $query->where('user_id', $userId)
          ->where('board_user.isactive', '1'));
      }
      $card = $cardQuery->find($cardId);

      if (!$card) {
        return response()->json([
          'success' => false,
          'message' => 'Card not found or access denied'
        ], 403);
      }

      // Check if user is card member, card creator, board admin, or super admin
      $cardCreatorUser = User::select('id')->where('username', $card->user_create)->first();
      $isCardCreator = $userId == ($cardCreatorUser->id ?? null);

      $userRole = DB::table('board_user')
        ->where('board_id', $card->list->board_id)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->value('role_in_board');
      $isAdmin = $isSuperAdmin || (strtolower($userRole) === 'admin');

      $isCardMember = $card->users()->where('user_id', $userId)
        ->wherePivot('isactive', '1')
        ->exists();

      $canUpload = $isSuperAdmin || $isAdmin || $isCardCreator || $isCardMember;

      if (!$canUpload) {
        return response()->json([
          'success' => false,
          'message' => 'Only card members, card creator, or board admins can upload attachments'
        ], 403);
      }

      $existingAttachment = Attachment::where('card_id', $cardId)
        ->where('filename', $filename)
        ->where('isactive', '1')
        ->first();

      if ($existingAttachment) {
        return response()->json([
          'success' => false,
          'message' => 'File dengan nama ini sudah ada di kartu ini.',
          'duplicate' => true
        ], 409);
      }

      $path = $file->store('attachments', 'public');

      $attachment = Attachment::create([
        'card_id' => $cardId,
        'filename' => $filename,
        'file_path' => $path,
        'type' => $file->getMimeType(),
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      $boardId = $card->list->board_id;
      $usersToNotify = $this->getUsersToNotify($card);

      $cardTitle = $card->title;
      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'attachment_added',
          "menambahkan lampiran \"{$filename}\" pada card \"{$cardTitle}\"",
          $boardId,
          $card->id
        );
      }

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
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardId = $request->get('card_id');
    $newListId = $request->get('list_id');
    $newPosition = $request->get('position');

    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'list_id' => 'required|integer|exists:lists,id',
      'position' => 'required|integer|min:0',
    ]);

    $cardQuery = Card::query();

    if (!$isSuperAdmin) {
      $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $card = $cardQuery->findOrFail($cardId);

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

    $card->list_id = $newListId;
    $card->user_update = $currentUsername;
    $card->position = -1;
    $card->save();

    $cards = Card::where('list_id', $newListId)
      ->where('isactive', '1')
      ->where('id', '!=', $card->id)
      ->orderBy('position', 'asc')
      ->get();

    $cardsArr = $cards->all();
    array_splice($cardsArr, $newPosition, 0, [$card]);

    foreach ($cardsArr as $index => $c) {
      $c->update(['position' => $index + 1]);
    }

    if ($oldListId !== $newListId) {
      $boardId = $targetList->board_id;
      $usersToNotify = $this->getUsersToNotify($card);

      foreach ($usersToNotify as $memberId) {
        NotificationsController::createNotification(
          $memberId,
          'card_moved',
          'memindahkan card "' . $card->title . '" dari "' . $oldList->title . '" ke "' . $targetList->title . '"',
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
   * Move a card to a different board
   */
  public function moveCardToBoard(Request $request, $data)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardId = $request->get('card_id');
    $targetBoardId = $request->get('target_board_id');
    $targetListId = $request->get('target_list_id');

    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'target_board_id' => 'required|integer|exists:boards,id',
      'target_list_id' => 'required|integer|exists:lists,id',
    ]);

    // Get the card with its current list and board
    $cardQuery = Card::with(['list.board']);

    if (!$isSuperAdmin) {
      $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $card = $cardQuery->findOrFail($cardId);
    $oldList = $card->list;
    $oldBoard = $oldList->board;

    // Verify target board access
    $targetBoardQuery = Board::query();
    if (!$isSuperAdmin) {
      $targetBoardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    $targetBoard = $targetBoardQuery->findOrFail($targetBoardId);

    // Verify target list belongs to target board
    $targetList = BoardList::where('id', $targetListId)
      ->where('board_id', $targetBoardId)
      ->where('isactive', '1')
      ->firstOrFail();

    // Check if target board is different from current board
    if ($oldBoard->id === $targetBoard->id) {
      return response()->json([
        'success' => false,
        'message' => 'Card already in this board. Use move card to list instead.'
      ], 400);
    }

    // Check permission - member of source board can move card to another board
    $isMemberOfSource = DB::table('board_user')
      ->where('board_id', $oldBoard->id)
      ->where('user_id', $userId)
      ->where('isactive', '1')
      ->exists();

    if (!$isSuperAdmin && !$isMemberOfSource) {
      return response()->json([
        'success' => false,
        'message' => 'Hanya member board yang dapat memindahkan card ke board lain'
      ], 403);
    }

    // Get the maximum position in target list
    $maxPosition = Card::where('list_id', $targetListId)
      ->where('isactive', '1')
      ->max('position') ?? 0;

    // Update card
    $card->list_id = $targetListId;
    $card->position = $maxPosition + 1;
    $card->user_update = $currentUsername;
    $card->save();

    // Create activity log
    Activity::create([
      'action' => 'card_moved_to_board',
      'description' => "memindahkan card \"{$card->title}\" dari board \"{$oldBoard->title}\" ke board \"{$targetBoard->title}\" (list: {$targetList->title})",
      'card_id' => $card->id,
      'board_id' => $targetBoard->id,
      'user_id' => $userId,
      'user_create' => $currentUsername,
      'isactive' => '1',
    ]);

    // Notify relevant users
    // Notify old board admins
    $oldBoardAdminIds = $this->getBoardAdminIds($oldBoard->id)->reject(fn($id) => $id == $userId);
    foreach ($oldBoardAdminIds as $adminId) {
      NotificationsController::createNotification(
        $adminId,
        'card_moved_to_board',
        "memindahkan card \"{$card->title}\" dari board \"{$oldBoard->title}\" ke board \"{$targetBoard->title}\"",
        $oldBoard->id,
        $card->id
      );
    }

    // Notify target board admins (if different from old board admins)
    $targetBoardAdminIds = $this->getBoardAdminIds($targetBoard->id)->reject(fn($id) => $id == $userId);
    $uniqueTargetAdmins = $targetBoardAdminIds->diff($oldBoardAdminIds);
    foreach ($uniqueTargetAdmins as $adminId) {
      NotificationsController::createNotification(
        $adminId,
        'card_moved_to_board',
        "memindahkan card \"{$card->title}\" dari board \"{$oldBoard->title}\" ke list \"{$targetList->title}\"",
        $targetBoard->id,
        $card->id
      );
    }

    return response()->json([
      'success' => true,
      'message' => 'Card moved to another board successfully',
      'card' => [
        'id' => $card->id,
        'old_board_id' => $oldBoard->id,
        'old_board_title' => $oldBoard->title,
        'new_board_id' => $targetBoard->id,
        'new_board_title' => $targetBoard->title,
        'new_list_id' => $targetListId,
        'new_list_title' => $targetList->title,
      ],
    ]);
  }

  /**
   * Move multiple cards to another board
   */
  public function moveCardsToBoard(Request $request, $data)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardIds = $request->get('card_ids', []);
    $targetBoardId = $request->get('target_board_id');
    $targetListId = $request->get('target_list_id');

    $request->validate([
      'card_ids' => 'required|array|min:1',
      'card_ids.*' => 'required|integer|exists:cards,id',
      'target_board_id' => 'required|integer|exists:boards,id',
      'target_list_id' => 'required|integer|exists:lists,id',
    ]);

    // Verify target board access
    $targetBoardQuery = Board::query();
    if (!$isSuperAdmin) {
      $targetBoardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    $targetBoard = $targetBoardQuery->findOrFail($targetBoardId);

    // Verify target list belongs to target board
    $targetList = BoardList::where('id', $targetListId)
      ->where('board_id', $targetBoardId)
      ->where('isactive', '1')
      ->firstOrFail();

    // Get the maximum position in target list
    $maxPosition = Card::where('list_id', $targetListId)
      ->where('isactive', '1')
      ->max('position') ?? 0;

    $movedCards = [];
    $errors = [];

    foreach ($cardIds as $cardId) {
      try {
        // Get the card with its current list and board
        $cardQuery = Card::with(['list.board']);

        if (!$isSuperAdmin) {
          $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
            $query->where('user_id', $userId)
              ->where('board_user.isactive', '1');
          });
        }

        $card = $cardQuery->find($cardId);

        if (!$card) {
          $errors[] = "Card ID {$cardId} tidak ditemukan atau tidak memiliki akses";
          continue;
        }

        $oldList = $card->list;
        $oldBoard = $oldList->board;

        // Check if target board is different from current board
        if ($oldBoard->id === $targetBoard->id) {
          $errors[] = "Card \"{$card->title}\" sudah berada di board ini";
          continue;
        }

        // Check permission - member of source board can move card to another board
        $isMemberOfSource = DB::table('board_user')
          ->where('board_id', $oldBoard->id)
          ->where('user_id', $userId)
          ->where('isactive', '1')
          ->exists();

        if (!$isSuperAdmin && !$isMemberOfSource) {
          $errors[] = "Tidak memiliki izin untuk memindahkan card \"{$card->title}\"";
          continue;
        }

        // Update card
        $maxPosition++;
        $card->list_id = $targetListId;
        $card->position = $maxPosition;
        $card->user_update = $currentUsername;
        $card->save();

        // Create activity log
        Activity::create([
          'action' => 'card_moved_to_board',
          'description' => "memindahkan card \"{$card->title}\" dari board \"{$oldBoard->title}\" ke board \"{$targetBoard->title}\" (list: {$targetList->title})",
          'card_id' => $card->id,
          'board_id' => $targetBoard->id,
          'user_id' => $userId,
          'user_create' => $currentUsername,
          'isactive' => '1',
        ]);

        $movedCards[] = [
          'id' => $card->id,
          'title' => $card->title,
          'old_board' => $oldBoard->title,
        ];
      } catch (\Exception $e) {
        $errors[] = "Gagal memindahkan card ID {$cardId}: " . $e->getMessage();
      }
    }

    // Send notifications only once (summary)
    if (count($movedCards) > 0) {
      $cardTitles = array_column($movedCards, 'title');
      $cardSummary = count($cardTitles) > 3
        ? implode(', ', array_slice($cardTitles, 0, 3)) . " dan " . (count($cardTitles) - 3) . " card lainnya"
        : implode(', ', $cardTitles);

      // Notify target board admins
      $targetBoardAdminIds = $this->getBoardAdminIds($targetBoard->id)->reject(fn($id) => $id == $userId);
      foreach ($targetBoardAdminIds as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'cards_moved_to_board',
          "memindahkan " . count($movedCards) . " card ({$cardSummary}) ke list \"{$targetList->title}\"",
          $targetBoard->id,
          null
        );
      }
    }

    if (count($movedCards) === 0) {
      return response()->json([
        'success' => false,
        'message' => 'Tidak ada card yang berhasil dipindahkan. ' . implode('; ', $errors),
      ], 400);
    }

    $message = count($movedCards) . ' card berhasil dipindahkan ke board "' . $targetBoard->title . '"';
    if (count($errors) > 0) {
      $message .= '. ' . count($errors) . ' card gagal dipindahkan.';
    }

    return response()->json([
      'success' => true,
      'message' => $message,
      'moved_cards' => $movedCards,
      'errors' => $errors,
      'target_board' => [
        'id' => $targetBoard->id,
        'title' => $targetBoard->title,
      ],
      'target_list' => [
        'id' => $targetList->id,
        'title' => $targetList->title,
      ],
    ]);
  }

  /**
   * Copy multiple cards to another board
   */
  public function copyCardsToBoard(Request $request, $data)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);
    $cardIds = $request->get('card_ids', []);
    $targetBoardId = $request->get('target_board_id');
    $targetListId = $request->get('target_list_id');
    $withComments = $request->get('with_comments', true);
    $withAttachments = $request->get('with_attachments', true);
    $withChecklists = $request->get('with_checklists', true);
    $withDeadline = $request->get('with_deadline', true);

    $request->validate([
      'card_ids' => 'required|array|min:1',
      'card_ids.*' => 'required|integer|exists:cards,id',
      'target_board_id' => 'required|integer|exists:boards,id',
      'target_list_id' => 'required|integer|exists:lists,id',
    ]);

    // Verify target board access
    $targetBoardQuery = Board::query();
    if (!$isSuperAdmin) {
      $targetBoardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }
    $targetBoard = $targetBoardQuery->findOrFail($targetBoardId);

    // Verify target list belongs to target board
    $targetList = BoardList::where('id', $targetListId)
      ->where('board_id', $targetBoardId)
      ->where('isactive', '1')
      ->firstOrFail();

    // Get the maximum position in target list
    $maxPosition = Card::where('list_id', $targetListId)
      ->where('isactive', '1')
      ->max('position') ?? 0;

    $copiedCards = [];
    $errors = [];

    foreach ($cardIds as $cardId) {
      try {
        // Get the source card with all its relations
        $cardQuery = Card::with([
          'users',
          'comments' => fn($q) => $q->where('isactive', '1'),
          'attachments' => fn($q) => $q->where('isactive', '1'),
          'customFields' => fn($q) => $q->where('isactive', '1'),
          'list.board'
        ]);

        if (!$isSuperAdmin) {
          $cardQuery->whereHas('list.board.users', function ($query) use ($userId) {
            $query->where('user_id', $userId)
              ->where('board_user.isactive', '1');
          });
        }

        $sourceCard = $cardQuery->find($cardId);

        if (!$sourceCard) {
          $errors[] = "Card ID {$cardId} tidak ditemukan atau tidak memiliki akses";
          continue;
        }

        $sourceBoard = $sourceCard->list->board;

        // Check permission - member of source board can copy card
        $isMemberOfSource = DB::table('board_user')
          ->where('board_id', $sourceBoard->id)
          ->where('user_id', $userId)
          ->where('isactive', '1')
          ->exists();

        if (!$isSuperAdmin && !$isMemberOfSource) {
          $errors[] = "Tidak memiliki izin untuk menyalin card \"{$sourceCard->title}\"";
          continue;
        }

        // Create new card (copy)
        $maxPosition++;
        $newCard = Card::create([
          'list_id' => $targetListId,
          'title' => $sourceCard->title,
          'description' => $sourceCard->description,
          'position' => $maxPosition,
          'due_date' => $withDeadline ? $sourceCard->due_date : null,
          'user_create' => $currentUsername,
          'isactive' => '1',
        ]);

        // Copy card members
        foreach ($sourceCard->users as $cardUser) {
          // Check if user is member of target board
          $isTargetBoardMember = DB::table('board_user')
            ->where('board_id', $targetBoardId)
            ->where('user_id', $cardUser->id)
            ->where('isactive', '1')
            ->exists();

          if ($isTargetBoardMember) {
            $newCard->users()->attach($cardUser->id, [
              'isactive' => '1',
            ]);
          }
        }

        // Copy comments if requested
        if ($withComments && $sourceCard->comments->count() > 0) {
          foreach ($sourceCard->comments as $comment) {
            Comment::create([
              'card_id' => $newCard->id,
              'user_id' => $comment->user_id,
              'content' => $comment->content,
              'original_message' => $comment->original_message,
              'user_create' => $comment->user_create,
              'isactive' => '1',
            ]);
          }
        }

        // Copy attachments if requested
        if ($withAttachments && $sourceCard->attachments->count() > 0) {
          foreach ($sourceCard->attachments as $attachment) {
            Attachment::create([
              'card_id' => $newCard->id,
              'filename' => $attachment->filename,
              'file_path' => $attachment->file_path,
              'type' => $attachment->type,
              'user_create' => $currentUsername,
              'isactive' => '1',
            ]);
          }
        }

        // Copy custom fields (checklists) if requested
        if ($withChecklists && $sourceCard->customFields->count() > 0) {
          foreach ($sourceCard->customFields as $customField) {
            CustomField::create([
              'card_id' => $newCard->id,
              'name' => $customField->name,
              'type' => $customField->type,
              'value' => $customField->value,
              'user_create' => $currentUsername,
              'isactive' => '1',
            ]);
          }
        }

        // Create activity log
        Activity::create([
          'action' => 'card_copied_to_board',
          'description' => "menyalin card \"{$sourceCard->title}\" dari board \"{$sourceBoard->title}\" ke board \"{$targetBoard->title}\" (list: {$targetList->title})",
          'card_id' => $newCard->id,
          'board_id' => $targetBoard->id,
          'user_id' => $userId,
          'user_create' => $currentUsername,
          'isactive' => '1',
        ]);

        $copiedCards[] = [
          'id' => $newCard->id,
          'title' => $newCard->title,
          'source_board' => $sourceBoard->title,
          'source_card_id' => $sourceCard->id,
        ];
      } catch (\Exception $e) {
        $errors[] = "Gagal menyalin card ID {$cardId}: " . $e->getMessage();
      }
    }

    // Send notifications only once (summary)
    if (count($copiedCards) > 0) {
      $cardTitles = array_column($copiedCards, 'title');
      $cardSummary = count($cardTitles) > 3
        ? implode(', ', array_slice($cardTitles, 0, 3)) . " dan " . (count($cardTitles) - 3) . " card lainnya"
        : implode(', ', $cardTitles);

      // Notify target board admins
      $targetBoardAdminIds = $this->getBoardAdminIds($targetBoard->id)->reject(fn($id) => $id == $userId);
      foreach ($targetBoardAdminIds as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'cards_copied_to_board',
          "menyalin " . count($copiedCards) . " card ({$cardSummary}) ke list \"{$targetList->title}\"",
          $targetBoard->id,
          null
        );
      }
    }

    if (count($copiedCards) === 0) {
      return response()->json([
        'success' => false,
        'message' => 'Tidak ada card yang berhasil disalin. ' . implode('; ', $errors),
      ], 400);
    }

    $message = count($copiedCards) . ' card berhasil disalin ke board "' . $targetBoard->title . '"';
    if (count($errors) > 0) {
      $message .= '. ' . count($errors) . ' card gagal disalin.';
    }

    return response()->json([
      'success' => true,
      'message' => $message,
      'copied_cards' => $copiedCards,
      'errors' => $errors,
      'target_board' => [
        'id' => $targetBoard->id,
        'title' => $targetBoard->title,
      ],
      'target_list' => [
        'id' => $targetList->id,
        'title' => $targetList->title,
      ],
    ]);
  }

  /**
   * Get lists from a board (for move card modal)
   */
  public function getBoardLists($boardId)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);

    $boardQuery = Board::query();
    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $board = $boardQuery->findOrFail($boardId);

    $lists = BoardList::where('board_id', $boardId)
      ->where('isactive', '1')
      ->orderBy('position', 'asc')
      ->get(['id', 'title', 'position']);

    // Get member count for warning in copy card modal
    $memberCount = DB::table('board_user')
      ->where('board_id', $boardId)
      ->where('isactive', '1')
      ->count();

    return response()->json([
      'success' => true,
      'lists' => $lists,
      'member_count' => $memberCount
    ]);
  }

  /**
   * Check card members before copy to another board
   * Returns card member count, board member count, and unmatched members
   */
  public function checkCopyCardMembers(Request $request, $boardId)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user->id;
    $isSuperAdmin = $this->isSuperAdmin($user);

    // Validate request
    $request->validate([
      'card_ids' => 'required|array',
      'card_ids.*' => 'integer|exists:cards,id',
    ]);

    $cardIds = $request->input('card_ids', []);

    // Check access to target board
    $boardQuery = Board::query();
    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $targetBoard = $boardQuery->findOrFail($boardId);

    // Get target board members
    $targetBoardMemberIds = DB::table('board_user')
      ->where('board_id', $boardId)
      ->where('isactive', '1')
      ->pluck('user_id')
      ->toArray();

    // Get unique members from selected cards
    $cardMembers = DB::table('card_user')
      ->whereIn('card_id', $cardIds)
      ->where('isactive', '1')
      ->distinct()
      ->pluck('user_id')
      ->toArray();

    // Find unmatched members (card members not in target board)
    $unmatchedMemberIds = array_diff($cardMembers, $targetBoardMemberIds);

    // Get unmatched member details
    $unmatchedMembers = [];
    if (!empty($unmatchedMemberIds)) {
      $unmatchedMembers = User::whereIn('id', $unmatchedMemberIds)
        ->get(['id', 'username', 'firstname', 'lastname', 'email', 'image'])
        ->map(function ($user) {
          return [
            'id' => $user->id,
            'name' => trim(($user->firstname ?? '') . ' ' . ($user->lastname ?? '')) ?: $user->username,
            'email' => $user->email,
            'avatar' => $user->image ? asset('storage/' . $user->image) : asset('img/default-avatar.png'),
          ];
        })
        ->toArray();
    }

    return response()->json([
      'success' => true,
      'card_member_count' => count($cardMembers),
      'board_member_count' => count($targetBoardMemberIds),
      'unmatched_members' => $unmatchedMembers,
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
    $newBoardId = $request->get('board_id');
    $newPosition = $request->get('position');

    $request->validate([
      'list_id' => 'required|integer|exists:lists,id',
      'board_id' => 'required|integer|exists:boards,id',
      'position' => 'required|integer|min:0',
    ]);

    $listQuery = BoardList::with('board');

    if (!$isSuperAdmin) {
      $listQuery->whereHas('board.users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $list = $listQuery->findOrFail($listId);

    $boardQuery = Board::query();

    if (!$isSuperAdmin) {
      $boardQuery->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      });
    }

    $targetBoard = $boardQuery->findOrFail($newBoardId);

    $oldBoardId = (int)$list->board_id;
    $oldBoardTitle = $list->board->title;

    $newBoardId = (int)$newBoardId;

    if (!$isSuperAdmin) {
      $isMemberOfTarget = DB::table('board_user')
        ->where('board_id', $newBoardId)
        ->where('user_id', $userId)
        ->where('isactive', '1')
        ->exists();

      if (!$isMemberOfTarget) {
        return response()->json([
          'success' => false,
          'message' => 'Hanya member board tujuan yang dapat memindahkan list'
        ], 403);
      }
    }

    $list->board_id = $newBoardId;
    $list->user_update = $currentUsername;
    $list->position = -1;
    $list->save();

    $lists = BoardList::where('board_id', $newBoardId)
      ->where('isactive', '1')
      ->where('id', '!=', $list->id)
      ->orderBy('position', 'asc')
      ->get();

    $listsArr = $lists->all();
    array_splice($listsArr, $newPosition, 0, [$list]);

    foreach ($listsArr as $index => $l) {
      $l->update(['position' => $index + 1]);
    }

    if ($oldBoardId !== $newBoardId) {

      $sourceBoardAdminIds = $this->getBoardAdminIds($oldBoardId)->reject(fn($id) => $id == $userId);
      $targetBoardAdminIds = $this->getBoardAdminIds($newBoardId)->reject(fn($id) => $id == $userId);

      $bothBoardAdmins = $sourceBoardAdminIds->intersect($targetBoardAdminIds);
      $onlySourceAdmins = $sourceBoardAdminIds->diff($targetBoardAdminIds);
      $onlyTargetAdmins = $targetBoardAdminIds->diff($sourceBoardAdminIds);

      foreach ($bothBoardAdmins as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'list_moved',
          "memindahkan list \"{$list->title}\" dari \"{$oldBoardTitle}\" ke \"{$targetBoard->title}\"",
          $newBoardId
        );
      }

      foreach ($onlySourceAdmins as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'list_moved',
          "memindahkan list \"{$list->title}\" dari \"{$oldBoardTitle}\" ke \"{$targetBoard->title}\"",
          $oldBoardId
        );
      }

      foreach ($onlyTargetAdmins as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'list_moved',
          "memindahkan list \"{$list->title}\" dari \"{$oldBoardTitle}\" ke \"{$targetBoard->title}\"",
          $newBoardId
        );
      }
    } else {
      $boardAdminIds = $this->getBoardAdminIds($newBoardId)->reject(fn($id) => $id == $userId);

      foreach ($boardAdminIds as $adminId) {
        NotificationsController::createNotification(
          $adminId,
          'list_reordered',
          "mengurutkan ulang list \"{$list->title}\"",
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
    $currentUsername = session('username');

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

    $perPage = request()->get('per_page', 20);
    $page = request()->get('page', 1);
    $search = request()->get('search', '');

    // Build query
    $query = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
      ->where('isactive', '1')
      ->where('username', '!=', $currentUsername);

    if (!empty($search)) {
      $query->where(function ($q) use ($search) {
        $q->where('firstname', 'like', '%' . $search . '%')
          ->orWhere('lastname', 'like', '%' . $search . '%')
          ->orWhere('username', 'like', '%' . $search . '%')
          ->orWhere('email', 'like', '%' . $search . '%')
          ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ['%' . $search . '%']);
      });
    }

    $users = $query->orderBy('firstname', 'asc')
      ->paginate($perPage, ['*'], 'page', $page);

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
      $currentUsername = session('username');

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

      $boardId = $request->get('board_id');

      if (!$boardId) {
        return response()->json([
          'success' => false,
          'message' => 'Board ID is required',
        ], 400);
      }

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

      $perPage = $request->get('per_page', 20);
      $page = $request->get('page', 1);
      $search = $request->get('search', '');

      $query = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
        ->whereHas('boards', function ($query) use ($boardId) {
          $query->where('board_id', $boardId)
            ->where('board_user.isactive', '1');
        })
        ->where('username', '!=', $currentUsername)
        ->where('idroles', '!=', 'admins');

      if (!empty($search)) {
        $query->where(function ($q) use ($search) {
          $q->where('firstname', 'like', '%' . $search . '%')
            ->orWhere('lastname', 'like', '%' . $search . '%')
            ->orWhere('username', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ['%' . $search . '%']);
        });
      }

      $users = $query->orderBy('firstname', 'asc')
        ->paginate($perPage, ['*'], 'page', $page);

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
   * Get available users to add to board (excludes super admins and current board members)
   */
  public function getAvailableUsersForBoard(Request $request)
  {
    try {
      $currentUsername = session('username');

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

      $boardId = $request->get('board_id');

      if (!$boardId) {
        return response()->json([
          'success' => false,
          'message' => 'Board ID is required',
        ], 400);
      }

      // Verify user has access to this board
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

      $perPage = $request->get('per_page', 20);
      $page = $request->get('page', 1);
      $search = $request->get('search', '');

      // Get all users excluding:
      // 1. Super admins (idroles = 'admins')
      // 2. Current user
      // 3. Users already in the board
      $query = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
        ->where('isactive', '1')
        ->where('username', '!=', $currentUsername)
        ->where('idroles', '!=', 'admins')
        ->whereNotIn('id', function ($query) use ($boardId) {
          $query->select('user_id')
            ->from('board_user')
            ->where('board_id', $boardId)
            ->where('isactive', '1');
        });

      if (!empty($search)) {
        $query->where(function ($q) use ($search) {
          $q->where('firstname', 'like', '%' . $search . '%')
            ->orWhere('lastname', 'like', '%' . $search . '%')
            ->orWhere('username', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ['%' . $search . '%']);
        });
      }

      $users = $query->orderBy('firstname', 'asc')
        ->paginate($perPage, ['*'], 'page', $page);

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
      Log::error("Error fetching available users: " . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Failed to fetch available users: ' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Fetch available board members
   */
  public function getBoardUsers($data)
  {
    try {
      $currentUsername = session('username');
      $user = User::find($currentUsername);
      $userId = $user->id;

      $boardId = $data['idencrypt'];

      $board = Board::whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
          ->where('board_user.isactive', '1');
      })->findOrFail($boardId);

      $users = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
        ->whereHas('boards', function ($query) use ($boardId) {
          $query->where('board_id', $boardId)
            ->where('board_user.isactive', '1');
        })
        ->where('username', '!=', $currentUsername)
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
        ->where('users.username', '!=', $currentUsername)
        ->where('users.idroles', '!=', 'admins')
        ->orderBy('users.firstname', 'asc')
        ->get();

      $ownerUsername = $board->user_create;

      $formattedMembers = $members->map(function ($member) use ($ownerUsername) {
        return [
          'id' => $member->id,
          'username' => $member->username,
          'name' => $member->firstname . ' ' . $member->lastname,
          'email' => $member->email,
          'image' => $member->image ? asset('storage/' . $member->image) : asset('assets/img/team-2.jpg'),
          'role' => $member->role,
          'is_owner' => $member->username === $ownerUsername,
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
      $currentUsername = session('username');
      $user = User::find($currentUsername);

      if (!$user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found'
        ], 404);
      }

      $userId = $user->id;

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

      $comments = Comment::with('user')
        ->where('card_id', $cardId)
        ->where('isactive', '1')
        ->orderBy('created_at', 'desc')
        ->get();

      // Add reactions to each comment
      $comments = $comments->map(function ($comment) {
        $comment->reactions = $this->getCommentReactions($comment->id);
        return $comment;
      });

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

      $cardExists = Card::find($cardId);
      if (!$cardExists) {
        return response()->json([
          'success' => false,
          'message' => 'Card not found'
        ], 404);
      }

      $card = Card::with(['list.board', 'users'])
        ->where('id', $cardId)
        ->first();

      if (!$card || !$card->list || !$card->list->board) {
        return response()->json([
          'success' => false,
          'message' => 'Card data incomplete - relationships not found'
        ], 500);
      }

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

      $comment = Comment::create([
        'card_id' => $cardId,
        'user_id' => $userId,
        'content' => $content,
        'original_message' => $originalMessage,
        'isactive' => '1',
        'user_create' => $currentUsername,
        'user_update' => $currentUsername,
      ]);

      $comment->load('user');

      $mentionedUsers = NotificationsController::processMentions(
        $content,
        $cardId,
        $card->list->board->id,
        $userId,
        $comment->id
      );

      $boardId = $card->list && $card->list->board ? $card->list->board->id : null;

      if ($boardId) {
        $usersToNotify = $this->getUsersToNotify($card, $mentionedUsers);

        foreach ($usersToNotify as $memberId) {
          NotificationsController::createNotification(
            $memberId,
            'comment_added',
            'mengomentari card "' . $card->title . '"',
            $boardId,
            $card->id
          );
        }
      } else {
        Log::warning("Cannot create notifications - board ID not found for card: $cardId");
      }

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
    $currentUsername = session('username');
    $user = User::find($currentUsername);

    if (!$user) {
      return response()->json([
        'success' => false,
        'message' => 'User not found'
      ], 404);
    }

    $userId = $user->id;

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

      $reply->load('user');

      NotificationsController::createNotification(
        $userId,
        'reply_added',
        'Anda membalas komentar pada card "' . $parentComment->card->title . '"',
        $boardId,
        $cardId
      );

      if ($parentComment->user_id != $userId) {
        NotificationsController::createNotification(
          $parentComment->user_id,
          'reply_received',
          $user->firstname . ' ' . $user->lastname . ' membalas komentar Anda pada card "' . $parentComment->card->title . '"',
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
   * Update a comment
   */
  public function updateComment(Request $request, $commentId)
  {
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

    $request->validate([
      'content' => 'required|string|max:1000',
    ]);

    try {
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

      if (!$isSuperAdmin && $comment->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only edit your own comments'
        ], 403);
      }

      $comment->content = $request->input('content');
      $comment->user_update = $currentUsername;
      $comment->save();

      $comment->load('user');

      return response()->json([
        'success' => true,
        'message' => 'Comment updated successfully',
        'comment' => [
          'id' => $comment->id,
          'content' => NotificationsController::formatMentionsInContent($comment->content),
          'raw_content' => $comment->content,
          'updated_at' => $comment->updated_at,
          'is_edited' => true,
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

      if (!$isSuperAdmin && $comment->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only delete your own comments'
        ], 403);
      }

      $comment->isactive = '0';
      $comment->user_update = $currentUsername;
      $comment->save();

      CommentReply::where('parent_comment_id', $commentId)
        ->update([
          'isactive' => '0',
          'user_update' => $currentUsername
        ]);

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

    $request->validate([
      'content' => 'required|string|max:1000',
    ]);

    try {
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

      if (!$isSuperAdmin && $reply->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only edit your own replies'
        ], 403);
      }

      $reply->content = $request->input('content');
      $reply->user_update = $currentUsername;
      $reply->save();

      $reply->load('user');

      return response()->json([
        'success' => true,
        'message' => 'Reply updated successfully',
        'reply' => [
          'id' => $reply->id,
          'content' => NotificationsController::formatMentionsInContent($reply->content),
          'raw_content' => $reply->content,
          'updated_at' => $reply->updated_at,
          'is_edited' => true,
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

      if (!$isSuperAdmin && $reply->user_id !== $userId) {
        return response()->json([
          'success' => false,
          'message' => 'You can only delete your own replies'
        ], 403);
      }

      $reply->isactive = '0';
      $reply->user_update = $currentUsername;
      $reply->save();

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
   * Add emoji reaction to a comment
   */
  public function addReaction(Request $request)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);

    if (!$user) {
      return response()->json([
        'success' => false,
        'message' => 'User not found'
      ], 404);
    }

    try {
      $commentId = $request->input('comment_id');
      $emoji = $request->input('emoji');

      if (!$commentId || !$emoji) {
        return response()->json([
          'success' => false,
          'message' => 'Comment ID and emoji are required'
        ], 400);
      }

      // Check if comment exists
      $comment = Comment::find($commentId);
      if (!$comment) {
        return response()->json([
          'success' => false,
          'message' => 'Comment not found'
        ], 404);
      }

      // Check if user already reacted with this EXACT emoji
      // Use BINARY comparison to ensure exact emoji matching (avoid collation issues)
      $existingReaction = CommentReaction::where('comment_id', $commentId)
        ->where('user_id', $user->id)
        ->whereRaw('BINARY emoji = ?', [$emoji])
        ->first();

      Log::info("Checking existing reaction - comment_id: $commentId, user_id: {$user->id}, emoji: $emoji, found: " . ($existingReaction ? 'yes (id: ' . $existingReaction->id . ')' : 'no'));

      if ($existingReaction) {
        // User already has this exact emoji - just return current reactions without changes
        $reactions = $this->getCommentReactions($commentId);
        return response()->json([
          'success' => true,
          'message' => 'Already reacted with this emoji',
          'reactions' => $reactions
        ]);
      }

      // Create the new reaction
      $reaction = CommentReaction::create([
        'comment_id' => $commentId,
        'user_id' => $user->id,
        'emoji' => $emoji,
        'user_create' => $currentUsername,
        'user_update' => $currentUsername
      ]);

      // Get updated reactions for this comment
      $reactions = $this->getCommentReactions($commentId);

      return response()->json([
        'success' => true,
        'message' => 'Reaction added successfully',
        'reaction' => $reaction,
        'reactions' => $reactions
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
   * Remove emoji reaction from a comment
   */
  public function removeReaction(Request $request)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);

    if (!$user) {
      return response()->json([
        'success' => false,
        'message' => 'User not found'
      ], 404);
    }

    try {
      $commentId = $request->input('comment_id');
      $emoji = $request->input('emoji');

      Log::info("Remove reaction request - comment_id: " . $commentId . ", emoji: " . $emoji . ", user_id: " . $user->id);

      if (!$commentId || !$emoji) {
        return response()->json([
          'success' => false,
          'message' => 'Comment ID and emoji are required'
        ], 400);
      }

      // Check if comment exists
      $comment = Comment::find($commentId);
      if (!$comment) {
        return response()->json([
          'success' => false,
          'message' => 'Comment not found'
        ], 404);
      }

      // Find and delete the reaction
      $reaction = CommentReaction::where('comment_id', $commentId)
        ->where('user_id', $user->id)
        ->whereRaw('BINARY emoji = ?', [$emoji])
        ->first();

      if (!$reaction) {
        // Reaction doesn't exist, just return current reactions
        $reactions = $this->getCommentReactions($commentId);
        return response()->json([
          'success' => true,
          'message' => 'Reaction already removed',
          'reactions' => $reactions
        ]);
      }

      $reaction->delete();

      // Get updated reactions for this comment
      $reactions = $this->getCommentReactions($commentId);

      return response()->json([
        'success' => true,
        'message' => 'Reaction removed successfully',
        'reactions' => $reactions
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
   * Get aggregated reactions for a comment
   */
  private function getCommentReactions($commentId)
  {
    $currentUsername = session('username');
    $user = User::find($currentUsername);
    $userId = $user ? $user->id : null;

    $reactions = CommentReaction::where('comment_id', $commentId)
      ->select('emoji', \DB::raw('COUNT(*) as count'))
      ->groupBy('emoji')
      ->get()
      ->map(function ($item) use ($commentId, $userId) {
        // Check if current user has reacted with this emoji
        $userReacted = false;
        if ($userId) {
          $userReacted = CommentReaction::where('comment_id', $commentId)
            ->where('user_id', $userId)
            ->whereRaw('BINARY emoji = ?', [$item->emoji])
            ->exists();
        }

        // Get users who reacted with this emoji
        $reactedUsers = CommentReaction::where('comment_id', $commentId)
          ->whereRaw('BINARY emoji = ?', [$item->emoji])
          ->with('user:id,firstname,lastname')
          ->get()
          ->map(function ($reaction) {
            if ($reaction->user) {
              return trim($reaction->user->firstname . ' ' . $reaction->user->lastname);
            }
            return null;
          })
          ->filter()
          ->toArray();

        return [
          'emoji' => $item->emoji,
          'count' => $item->count,
          'user_reacted' => $userReacted,
          'users' => $reactedUsers
        ];
      })
      ->toArray();

    return $reactions;
  }

  /**
   * Update card reminder
   */
  public function updateReminder(Request $request)
  {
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

    $request->validate([
      'card_id' => 'required|integer|exists:cards,id',
      'reminder_days_before' => 'nullable|integer|in:1,2,3,7',
    ]);

    try {
      $cardId = $request->input('card_id');
      $reminderDaysBefore = $request->input('reminder_days_before');

      $card = Card::with(['list.board'])->find($cardId);

      if (!$card) {
        return response()->json([
          'success' => false,
          'message' => 'Card not found'
        ], 404);
      }

      $board = $card->list->board;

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

      if (!$isSuperAdmin) {
        $cardCreator = User::where('username', $card->user_create)->first();
        $isCardCreator = $cardCreator && $cardCreator->id === $userId;

        $userRole = DB::table('board_user')
          ->where('board_id', $board->id)
          ->where('user_id', $userId)
          ->where('isactive', '1')
          ->value('role_in_board');

        $isBoardAdmin = $userRole && strtolower($userRole) === 'admin';

        if (!$isCardCreator && !$isBoardAdmin) {
          return response()->json([
            'success' => false,
            'message' => 'Only the card creator or board admin can set reminders'
          ], 403);
        }
      }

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
      $action = $request->input('action');
      $boardId = $request->input('board_id');
      $userId = $request->input('user_id');
      $role = strtolower($request->input('role', 'member'));

      $validRoles = ['admin', 'member', 'viewer'];
      if (!in_array($role, $validRoles)) {
        $role = 'member';
      }

      if (!$action || !$boardId || !$userId) {
        return response()->json([
          'success' => false,
          'message' => 'Missing required fields: action, board_id, user_id'
        ], 400);
      }

      $board = Board::find($boardId);
      if (!$board) {
        return response()->json([
          'success' => false,
          'message' => 'Board not found'
        ], 404);
      }

      $user = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
        ->where('id', $userId)
        ->first();
      if (!$user) {
        return response()->json([
          'success' => false,
          'message' => 'User not found'
        ], 404);
      }

      $currentUser = User::find(session('username'));
      if (!$currentUser) {
        return response()->json([
          'success' => false,
          'message' => 'Unauthorized'
        ], 401);
      }

      $isSuperAdmin = $this->isSuperAdmin($currentUser);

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

          DB::table('board_user')->insert([
            'board_id' => $boardId,
            'user_id' => $userId,
            'role_in_board' => $role,
            'isactive' => '1',
            'created_at' => now(),
            'updated_at' => now()
          ]);

          // Clear cache after adding new member
          Cache::forget("board_admins_{$boardId}");

          $boardMemberIds = $this->getBoardAdminIds($boardId)->reject(fn($id) => $id == $currentUser->id);

          $userName = trim("{$user->firstname} {$user->lastname}") ?: $user->username;

          foreach ($boardMemberIds as $memberId) {
            $description = $memberId == $userId
              ? "menambahkan Anda ke board"
              : "menambahkan \"{$userName}\" ke board";

            NotificationsController::createNotification(
              $memberId,
              'board_member_added',
              $description,
              $boardId
            );
          }

          return response()->json([
            'success' => true,
            'message' => 'User added to board successfully',
            'user' => [
              'id' => $user->id,
              'name' => $userName,
              'email' => $user->email,
              'image' => $user->image ? asset('storage/' . $user->image) : asset('assets/img/team-2.jpg'),
              'role' => $role
            ]
          ]);

        case 'remove':
        case 'remove_board_member':
          if ($board->user_create === $user->username) {
            return response()->json([
              'success' => false,
              'message' => 'Cannot remove board owner'
            ], 400);
          }

          DB::table('board_user')
            ->where('board_id', $boardId)
            ->where('user_id', $userId)
            ->delete();

          // Remove user from all cards in this board
          $cardIds = DB::table(table: 'cards')
            ->join('board_user', 'cards.user_id', '=', 'board_user.user_id')
            ->where('board_user.board_id', $boardId)
            ->where('cards.isactive', '1')
            ->pluck('cards.id');

          if ($cardIds->isNotEmpty()) {
            DB::table('card_user')
              ->whereIn('card_id', $cardIds)
              ->where('user_id', $userId)
              ->delete();
          }

          // Clear cache after removing member
          Cache::forget("board_admins_{$boardId}");

          $boardMemberIds = $this->getBoardAdminIds($boardId)->reject(fn($id) => $id == $currentUser->id);

          $userName = trim("{$user->firstname} {$user->lastname}") ?: $user->username;

          foreach ($boardMemberIds as $memberId) {
            $description = $memberId == $userId
              ? "menghapus Anda dari board"
              : "menghapus \"{$userName}\" dari board";

            NotificationsController::createNotification(
              $memberId,
              'board_member_removed',
              $description,
              $boardId
            );
          }

          return response()->json([
            'success' => true,
            'message' => 'User removed from board successfully'
          ]);

        case 'set_role':
        case 'set_board_role':
          if ($board->user_create === $user->username) {
            return response()->json([
              'success' => false,
              'message' => 'Cannot change role of board owner'
            ], 400);
          }

          DB::table('board_user')
            ->where('board_id', $boardId)
            ->where('user_id', $userId)
            ->where('isactive', '1')
            ->update(['role_in_board' => $role, 'updated_at' => now()]);

          // Clear cache after role change
          Cache::forget("board_admins_{$boardId}");

          $boardMemberIds = $this->getBoardAdminIds($boardId)->reject(fn($id) => $id == $currentUser->id);

          $userName = trim("{$user->firstname} {$user->lastname}") ?: $user->username;

          foreach ($boardMemberIds as $memberId) {
            $description = $memberId == $userId
              ? "memperbarui role Anda menjadi \"{$role}\""
              : "memperbarui role \"{$userName}\" menjadi \"{$role}\"";

            NotificationsController::createNotification(
              $memberId,
              'role_updated',
              $description,
              $boardId
            );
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
      Log::error("Error managing board member: {$e->getMessage()}");
      return response()->json([
        'success' => false,
        'message' => 'Error managing board member: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Export board data to Excel or PDF
   */
  /**
   * Clean HTML content from rich text editor for plain text export
   * Converts block elements and <br> to newlines, &nbsp; to spaces, then strips remaining tags
   */
  private function cleanHtmlForExport($html)
  {
    if (empty($html)) return '';

    $text = $html;

    // Convert <br> variants to newline
    $text = preg_replace('/<br\s*\/?>/i', "\n", $text);

// Convert closing block tags to newline (</p>, </div>, </li>, </h1>-</h6>)
$text = preg_replace('/<\ /(p|div|li|h[1-6]|tr|blockquote)>/i', "\n", $text);

    // Convert <li> opening to "- " for list items
        $text = preg_replace('/<li[^>]*>/i', '- ', $text);

            // Decode HTML entities (&nbsp; → space, &amp; → &, etc.)
            $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

            // Strip all remaining HTML tags
            $text = strip_tags($text);

            // Collapse multiple consecutive newlines into max 2
            $text = preg_replace('/\n{3,}/', "\n\n", $text);

            // Trim whitespace from each line and overall
            $lines = array_map('trim', explode("\n", $text));
            $text = implode("\n", $lines);

            return trim($text);
            }

            public function export(Request $request)
            {
            try {
            $currentUsername = session('username');
            $user = User::find($currentUsername);
            $userId = $user->id;
            $isSuperAdmin = $this->isSuperAdmin($user);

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

            $isAdmin = $isSuperAdmin;

            if (!$isSuperAdmin) {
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
            }

            $boardQuery = Board::query();

            if (!$isSuperAdmin) {
            $boardQuery->whereHas('users', function ($query) use ($userId) {
            $query->where('users.id', $userId);
            });
            }

            $board = $boardQuery->with([
            'lists.cards' => function ($query) use ($dateFrom, $dateTo, $isAdmin, $userId) {
            $query->where('cards.isactive', '1');

            if (!$isAdmin) {
            $query->whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId)
            ->where('card_user.isactive', '1');
            });
            }

            if ($dateFrom) {
            $query->whereDate('cards.created_at', '>=', $dateFrom);
            }
            if ($dateTo) {
            $query->whereDate('cards.created_at', '<=', $dateTo); } $query->orderBy('position');
                },
                'lists.cards.customFields' => function ($query) {
                $query->where('isactive', '1');
                }
                ])->findOrFail($boardId);

                // Derive unique custom field names and their types from eager-loaded relations
                $customFieldsInfo = $board->lists
                ->flatMap(fn($list) => $list->cards)
                ->flatMap(fn($card) => $card->customFields)
                ->unique('name')
                ->mapWithKeys(fn($field) => [$field->name => $field->type])
                ->toArray();

                $allCustomFieldNames = collect($customFieldsInfo)->keys()->sort()->values()->toArray();

                $exportData = [];

                foreach ($board->lists as $list) {
                foreach ($list->cards as $card) {
                $customFieldsMap = [];
                foreach ($card->customFields as $field) {
                if ($field->type === 'date' && !empty($field->value)) {
                try {
                $customFieldsMap[$field->name] = \Carbon\Carbon::parse($field->value);
                } catch (\Exception $e) {
                $customFieldsMap[$field->name] = $field->value;
                }
                } else {
                $customFieldsMap[$field->name] = $field->value;
                }
                }

                $rowData = [
                'List' => $list->title,
                'Card Title' => $card->title,
                'Description' => $this->cleanHtmlForExport($card->description ?? ''),
                'Created By' => $card->user_create,
                'Created Date' => $card->created_at ? $card->created_at : null,
                'Due Date' => $card->due_date ? \Carbon\Carbon::parse($card->due_date) : null,
                'Status' => $card->isactive == '1' ? 'Active' : 'Archived',
                ];

                foreach ($allCustomFieldNames as $fieldName) {
                $rowData[$fieldName] = $customFieldsMap[$fieldName] ?? '';
                }

                $exportData[] = $rowData;
                }
                }

                if ($format === 'excel') {
                return $this->exportToExcel($exportData, $board, $customFieldsInfo);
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
                private function exportToExcel($data, $board, $customFieldsInfo = [])
                {
                $filename = 'board_' . $board->id . '_export_' . date('Y-m-d_His') . '.xlsx';

                try {
                $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                $sheet = $spreadsheet->getActiveSheet();

                $sheet->setTitle('Board Export');

                if (!empty($data)) {
                $headers = array_keys($data[0]);

                $getColumnLetter = function ($index) {
                $letter = '';
                while ($index > 0) {
                $index--;
                $letter = chr(65 + ($index % 26)) . $letter;
                $index = intdiv($index, 26);
                }
                return $letter;
                };

                $colIndex = 1;
                foreach ($headers as $header) {
                $colLetter = $getColumnLetter($colIndex);
                $sheet->setCellValue($colLetter . '1', $header);
                $colIndex++;
                }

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
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP,
                ],
                ];
                $lastColIndex = count($headers);
                $lastCol = $getColumnLetter($lastColIndex);
                $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray($headerStyle);

                // Track date columns for formatting
                $dateColumns = [];
                $colIndex = 1;
                foreach ($headers as $header) {
                if (
                in_array($header, ['Created Date', 'Due Date']) ||
                (isset($customFieldsInfo) && isset($customFieldsInfo[$header]) && $customFieldsInfo[$header] === 'date')
                ) {
                $dateColumns[] = $getColumnLetter($colIndex);
                }
                $colIndex++;
                }

                $row = 2;
                foreach ($data as $rowData) {
                $colIndex = 1;
                foreach ($rowData as $key => $value) {
                $colLetter = $getColumnLetter($colIndex);
                $cellRef = $colLetter . $row;

                if ($value instanceof \Carbon\Carbon) {
                $excelDate = \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value);
                $sheet->setCellValue($cellRef, $excelDate);
                $sheet->getStyle($cellRef)->getNumberFormat()
                ->setBuiltInFormatCode(14);
                } else {
                $sheet->setCellValue($cellRef, $value);
                if ($key === 'Description' && !empty($value) && str_contains($value, "\n")) {
                $sheet->getStyle($cellRef)->getAlignment()->setWrapText(true);
                $sheet->getStyle($cellRef)->getAlignment()->setVertical(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
                );
                }
                }
                $colIndex++;
                }
                $row++;
                }

                for ($colIndex = 1; $colIndex <= $lastColIndex; $colIndex++) { $colLetter=$getColumnLetter($colIndex);
                    $sheet->getColumnDimension($colLetter)->setAutoSize(true);
                    }

                    $styleArray = [
                    'borders' => [
                    'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                    ],
                    ],
                    ];
                    $sheet->getStyle('A1:' . $lastCol . ($row - 1))->applyFromArray($styleArray);

                    // Apply vertical top to all data rows
                    $sheet->getStyle('A2:' . $lastCol . ($row - 1))->getAlignment()->setVertical(
                    \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
                    );

                    $sheet->freezePane('A2');
                    }

                    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

                    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                    header('Content-Disposition: attachment; filename="' . $filename . '"');
                    header('Cache-Control: max-age=0');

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
                    $filename = 'board_' . $board->id . '_export_' . date('Y-m-d_His') . '.pdf';

                    try {
                    $mpdf = new \Mpdf\Mpdf([
                    'mode' => 'utf-8',
                    'format' => 'A4-L',
                    'margin_left' => 10,
                    'margin_right' => 10,
                    'margin_top' => 10,
                    'margin_bottom' => 10,
                    ]);

                    $html = '<h1 style="text-align: center;">Board Export: ' . htmlspecialchars($board->title) . '</h1>
                    ';
                    $html .= '<p style="text-align: center; color: #666;">Generated: ' . date('Y-m-d H:i:s') . '</p>';
                    $html .= '<table border="1" cellpadding="5" cellspacing="0"
                        style="width: 100%; border-collapse: collapse; font-size: 10px;">';

                        if (!empty($data)) {
                        $html .= '<thead>
                            <tr style="background-color: #f0f0f0;">';
                                foreach (array_keys($data[0]) as $header) {
                                $html .= '<th style="text-align: left; vertical-align: top; font-weight: bold;">' .
                                    htmlspecialchars($header) . '</th>';
                                }
                                $html .= '</tr>
                        </thead>';

                        $html .= '<tbody>';
                            foreach ($data as $row) {
                            $html .= '<tr>';
                                foreach ($row as $key => $cell) {
                                if ($cell instanceof \Carbon\CarbonInterface || $cell instanceof \DateTimeInterface) {
                                $cell = $cell->format('Y-m-d');
                                }

                                if (is_array($cell) || is_object($cell)) {
                                $cell = json_encode($cell, JSON_UNESCAPED_UNICODE);
                                }

                                $cellContent = htmlspecialchars((string) ($cell ?? ''));
                                $cellContent = nl2br($cellContent);
                                $html .= '<td style="vertical-align: top;">' . $cellContent . '</td>';
                                }
                                $html .= '</tr>';
                            }
                            $html .= '</tbody>';
                        } else {
                        $html .= '<tr>
                            <td colspan="100%" style="text-align: center; padding: 20px;">No data to export</td>
                        </tr>';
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
                    */
                    public function getMembersForMention(Request $request)
                    {
                    try {
                    $query = $request->input('query', '');
                    $boardId = $request->input('board_id');

                    $usersQuery = User::query()
                    ->select('id', 'firstname', 'lastname', 'username', 'email', 'image')
                    ->where('isactive', '1')
                    ->where('idroles', '!=', 'admins');

                    if ($boardId) {
                    $usersQuery->whereHas('boards', function ($q) use ($boardId) {
                    $q->where('boards.id', $boardId)
                    ->where('board_user.isactive', '1');
                    });
                    }

                    if (!empty($query)) {
                    $usersQuery->where(function ($q) use ($query) {
                    $q->where('username', 'LIKE', "%{$query}%")
                    ->orWhere('firstname', 'LIKE', "%{$query}%")
                    ->orWhere('lastname', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%");
                    });
                    }

                    $users = $usersQuery->limit(10)->get();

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

                    /**
                    * Update MIS setting for a board (Admin only)
                    */
                    public function updateMisSetting(Request $request)
                    {
                    try {
                    $request->validate([
                    'board_id' => 'required|exists:boards,id',
                    'enable_mis' => 'required|boolean',
                    ]);

                    $board = Board::findOrFail($request->board_id);
                    $user = auth()->user();

                    $isAdmin = $this->isSuperAdmin($user) ||
                    DB::table('board_user')
                    ->where('board_id', $board->id)
                    ->where('user_id', $user->id)
                    ->where('role_in_board', 'admin')
                    ->where('isactive', '1')
                    ->exists();

                    if (!$isAdmin) {
                    return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin board yang dapat mengubah pengaturan ini'
                    ], 403);
                    }

                    $board->enable_mis = $request->enable_mis;
                    $board->save();

                    Activity::create([
                    'board_id' => $board->id,
                    'user_id' => $user->id,
                    'action' => $request->enable_mis ? 'mengaktifkan fitur MIS' : 'menonaktifkan fitur MIS',
                    'description' => 'Pengaturan fitur MIS diubah oleh ' . $user->username,
                    ]);

                    return response()->json([
                    'success' => true,
                    'message' => $request->enable_mis ? 'Fitur MIS berhasil diaktifkan' : 'Fitur MIS berhasil
                    dinonaktifkan'
                    ]);
                    } catch (\Exception $e) {
                    Log::error('Error updating MIS setting: ' . $e->getMessage());
                    return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                    ], 500);
                    }
                    }

                    /**
                    * Get all tasks for a specific card (intern)
                    */
                    public function getInternTasks(Request $request, $cardId)
                    {
                    try {
                    $card = Card::with('list.board')->findOrFail($cardId);
                    $user = auth()->user();
                    $board = $card->list->board;

                    if (!$this->hasAccessToBoard($user, $board)) {
                    return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke board ini'
                    ], 403);
                    }

                    $tasks = \App\Models\InternTask::where('card_id', $cardId)
                    ->orderBy('deadline', 'asc')
                    ->orderBy('created_at', 'desc')
                    ->get();

                    return response()->json([
                    'success' => true,
                    'tasks' => $tasks
                    ]);
                    } catch (\Exception $e) {
                    Log::error('Error fetching intern tasks: ' . $e->getMessage());
                    return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                    ], 500);
                    }
                    }

                    /**
                    * Create a new task for intern
                    */
                    public function storeInternTask(Request $request)
                    {
                    try {
                    $request->validate([
                    'card_id' => 'required|exists:cards,id',
                    'board_id' => 'nullable|exists:boards,id',
                    'website' => 'nullable|string|max:255',
                    'uraian' => 'nullable|string',
                    'deadline' => 'nullable|date',
                    'status' => 'nullable|in:Belum Mulai,Sedang Dikerjakan,Selesai,Tertunda',
                    'catatan' => 'nullable|string',
                    ]);

                    $card = Card::with('list.board')->findOrFail($request->card_id);
                    $user = auth()->user();
                    $board = $card->list->board;

                    if (!$this->hasAccessToBoard($user, $board)) {
                    return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke board ini'
                    ], 403);
                    }

                    if (!$board->enable_mis) {
                    return response()->json([
                    'success' => false,
                    'message' => 'Fitur MIS tidak diaktifkan untuk board ini'
                    ], 403);
                    }

                    $task = \App\Models\InternTask::create([
                    'board_id' => $board->id,
                    'list_id' => $card->list_id,
                    'card_id' => $card->id,
                    'website' => $request->website,
                    'uraian' => $request->uraian,
                    'deadline' => $request->deadline,
                    'status' => $request->status ?? 'Belum Mulai',
                    'catatan' => $request->catatan,
                    ]);

                    Activity::create([
                    'board_id' => $board->id,
                    'card_id' => $card->id,
                    'user_id' => $user->id,
                    'action' => 'menambahkan task baru',
                    'description' => 'Task: ' . ($request->website ?: 'Tanpa judul'),
                    'user_create' => $user->username,
                    ]);

                    return response()->json([
                    'success' => true,
                    'message' => 'Task berhasil ditambahkan',
                    'task' => $task
                    ]);
                    } catch (\Exception $e) {
                    Log::error('Error creating intern task: ' . $e->getMessage());
                    return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                    ], 500);
                    }
                    }

                    /**
                    * Update an existing intern task
                    */
                    public function updateInternTask(Request $request, $taskId)
                    {
                    try {
                    $request->validate([
                    'website' => 'nullable|string|max:255',
                    'uraian' => 'nullable|string',
                    'deadline' => 'nullable|date',
                    'status' => 'nullable|in:Belum Mulai,Sedang Dikerjakan,Selesai,Tertunda',
                    'catatan' => 'nullable|string',
                    ]);

                    $task = \App\Models\InternTask::with('card.list.board')->findOrFail($taskId);
                    $card = $task->card;
                    $user = auth()->user();
                    $board = $card->list->board;

                    if (!$this->hasAccessToBoard($user, $board)) {
                    return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke board ini'
                    ], 403);
                    }

                    $oldStatus = $task->status;

                    $task->update([
                    'website' => $request->has('website') ? $request->website : $task->website,
                    'uraian' => $request->has('uraian') ? $request->uraian : $task->uraian,
                    'deadline' => $request->has('deadline') ? $request->deadline : $task->deadline,
                    'status' => $request->has('status') ? $request->status : $task->status,
                    'catatan' => $request->has('catatan') ? $request->catatan : $task->catatan,
                    ]);

                    if ($request->has('status') && $oldStatus !== $request->status) {
                    Activity::create([
                    'board_id' => $board->id,
                    'card_id' => $card->id,
                    'user_id' => $user->id,
                    'action' => 'mengubah status task',
                    'description' => "Task '" . ($task->website ?: 'Tanpa judul') . "' dari '{$oldStatus}' ke
                    '{$request->status}'",
                    'user_create' => $user->username,
                    ]);
                    }

                    return response()->json([
                    'success' => true,
                    'message' => 'Task berhasil diperbarui',
                    'task' => $task
                    ]);
                    } catch (\Exception $e) {
                    Log::error('Error updating intern task: ' . $e->getMessage());
                    return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                    ], 500);
                    }
                    }

                    /**
                    * Delete an intern task
                    */
                    public function deleteInternTask(Request $request, $taskId)
                    {
                    try {
                    $task = \App\Models\InternTask::with('card.list.board')->findOrFail($taskId);
                    $card = $task->card;
                    $user = auth()->user();
                    $board = $card->list->board;

                    if (!$this->hasAccessToBoard($user, $board)) {
                    return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke board ini'
                    ], 403);
                    }

                    $taskName = $task->website ?: 'Task';
                    $task->delete();

                    Activity::create([
                    'board_id' => $board->id,
                    'card_id' => $card->id,
                    'user_id' => $user->id,
                    'action' => 'menghapus task',
                    'description' => "Task: {$taskName}",
                    'user_create' => $user->username,
                    ]);

                    return response()->json([
                    'success' => true,
                    'message' => 'Task berhasil dihapus'
                    ]);
                    } catch (\Exception $e) {
                    Log::error('Error deleting intern task: ' . $e->getMessage());
                    return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                    ], 500);
                    }
                    }

                    /**
                    * Check if user has access to board
                    */
                    private function hasAccessToBoard($user, $board)
                    {
                    if (!$user) return false;

                    if ($this->isSuperAdmin($user)) return true;

                    return DB::table('board_user')
                    ->where('board_id', $board->id)
                    ->where('user_id', $user->id)
                    ->where('isactive', '1')
                    ->exists();
                    }
                    }