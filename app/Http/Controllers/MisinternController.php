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
use App\Models\InternTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class MisinternController extends Controller
{
    private const CARD_COLOR_OPTIONS = [
        'task-card-white',
        'task-card-pastel-1',
        'task-card-pastel-2',
        'task-card-pastel-3',
        'task-card-pastel-4',
        'task-card-pastel-5',
        'task-card-pastel-6',
    ];

    // Status mapping from frontend to database enum
    private $statusMap = [
        'belum' => 'Belum Mulai',
        'dikerjakan' => 'Sedang Dikerjakan',
        'selesai' => 'Selesai',
        'tertunda' => 'Tertunda'
    ];

    /**
     * Check if current user is super admin
     */
    private function isSuperAdmin($user)
    {
        return $user && $user->idroles === 'admins';
    }

    private function normalizeCardColor(?string $cardColor): ?string
    {
        if (!$cardColor) {
            return 'task-card-white';
        }

        return in_array($cardColor, self::CARD_COLOR_OPTIONS, true) ? $cardColor : 'task-card-white';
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
     * Display a listing of the resource (Board List) - Clone from BoardsController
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

        $boardColumns = ['id', 'title', 'image_path', 'user_create', 'created_at', 'updated_at', 'isactive', 'enable_mis'];

        // Only get boards with enable_mis = true
        if ($isSuperAdmin) {
            $data['recently_viewed'] = Board::select($boardColumns)
                ->where('isactive', '1')
                ->where('enable_mis', true)
                ->orderBy('updated_at', 'desc')
                ->limit(5)
                ->get();
        } else {
            $data['recently_viewed'] = Board::select($boardColumns)
                ->where('isactive', '1')
                ->where('enable_mis', true)
                ->whereHas('users', function ($query) use ($userId) {
                    $query->where('user_id', $userId)
                        ->where('board_user.isactive', '1');
                })
                ->orderBy('updated_at', 'desc')
                ->limit(5)
                ->get();
        }

        if ($isSuperAdmin) {
            $data['my_boards'] = Board::select($boardColumns)
                ->where('isactive', '1')
                ->where('enable_mis', true)
                ->orderBy('created_at', 'desc')
                ->get();
            $data['shared_boards'] = collect();
        } else {
            $allUserBoards = Board::select($boardColumns)
                ->where('isactive', '1')
                ->where('enable_mis', true)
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

        // Load available users for member selection in board creation
        $data['available_users'] = User::select('id', 'username', 'firstname', 'lastname', 'email', 'image')
            ->where('isactive', '1')
            ->where('username', '!=', $currentUsername)
            ->orderBy('firstname', 'asc')
            ->limit(20)
            ->get()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'username' => $u->username,
                    'name' => trim($u->firstname . ' ' . $u->lastname) ?: $u->username,
                    'email' => $u->email,
                    'image' => $u->image ? asset('storage/' . $u->image) : asset('assets/img/team-2.jpg'),
                ];
            });
        
        // Flag for MIS mode
        $data['is_mis_mode'] = true;

        return view($data['url'], $data);
    }

    /**
     * Display the specified board (Kanban View) - Clone from BoardsController
     */
    public function show($data)
    {
        $currentUsername = session('username');
        $user = User::find($currentUsername);

        if (!$user) {
            abort(401, 'User not authenticated');
        }

        // AJAX dispatch: reuse BoardsController::getCard() for full-featured card modal
        if (request()->ajax() && request()->has('card_id')) {
            return app(BoardsController::class)->getCard(request());
        }

        $userId = $user->id;
        $isSuperAdmin = $this->isSuperAdmin($user);

        $id = $data['idencrypt'];
        $data['current_user_id'] = $userId;

        $currentUserBoardRole = $isSuperAdmin ? 'admin' : DB::table('board_user')
            ->where('board_id', $id)
            ->where('user_id', $userId)
            ->where('isactive', '1')
            ->value('role_in_board');

        $isAdmin = $isSuperAdmin || ($currentUserBoardRole && strtolower($currentUserBoardRole) === 'admin');

        $boardQuery = Board::where('isactive', '1')
            ->where('enable_mis', true)
            ->with([
                'lists' => function ($query) {
                    $query->where('isactive', '1')->orderBy('position', 'asc');
                },
                'lists.cards' => function ($query) use ($userId, $isAdmin) {
                    $query->select(['id', 'list_id', 'title', 'card_color', 'due_date', 'position', 'user_create', 'created_at', 'isactive'])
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

        $board = $boardQuery->find($id);

        if (!$board) {
            abort(404, 'Board tidak ditemukan atau MIS tidak diaktifkan');
        }

        $data['board'] = $board;
        $data['lists'] = $board->lists;

        // For non-admin users, hide lists that have no cards assigned to them
        if (!$isAdmin) {
            $data['lists'] = $data['lists']->filter(function ($list) {
                return $list->cards->count() > 0;
            });
        }

        $data['cards_by_list'] = [];
        foreach ($data['lists'] as $list) {
            $data['cards_by_list'][$list->id] = $list->cards;
        }

        $board->touch();

        // Get board members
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

        $data['board_owner'] = $board->user_create;
        $data['current_user_role'] = $isSuperAdmin ? 'admin' : ($currentUserBoardRole ? strtolower($currentUserBoardRole) : null);

        // Archived cards
        $archivedCardsQuery = $board->cards()->where('cards.isactive', '0');
        if (!$isAdmin) {
            $archivedCardsQuery->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)->where('card_user.isactive', '1');
            });
        }
        $data['archived_cards'] = $archivedCardsQuery->get();

        // Archived lists
        $data['archived_lists'] = $board->lists()->where('lists.isactive', '0')->get();

        // Movable boards (MIS only)
        $data['movable_boards'] = Board::where('isactive', '1')
            ->where('enable_mis', true)
            ->where('id', '!=', $id)
            ->whereHas('users', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            })
            ->orderBy('title', 'asc')
            ->get(['id', 'title', 'user_create'])
            ->map(function ($b) use ($userId, $currentUsername) {
                $role = \DB::table('board_user')
                    ->where('board_id', $b->id)
                    ->where('user_id', $userId)
                    ->where('isactive', '1')
                    ->value('role_in_board');
                $b->user_role = $b->user_create === $currentUsername ? 'owner' : strtolower($role ?? 'member');
                return $b;
            });

        // MIS mode flag
        $data['is_mis_mode'] = true;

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
    }

    /**
     * Create a new MIS Board
     */
    private function createBoard(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'image_path' => 'nullable|string',
                'custom_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'description' => 'nullable|string|max:1000'
            ]);

            $currentUsername = session('username');
            $user = User::find($currentUsername);

            // Handle image upload or color
            $imagePath = $request->image_path ?? '#1e8c94';
            if ($request->hasFile('custom_image')) {
                $imagePath = $request->file('custom_image')->store('board_images', 'public');
            }

            $board = Board::create([
                'title' => $request->title,
                'image_path' => $imagePath,
                'enable_mis' => true, // Always enable MIS for boards created from MIS menu
                'isactive' => '1',
                'user_create' => $currentUsername
            ]);

            // Add creator as admin
            DB::table('board_user')->insert([
                'board_id' => $board->id,
                'user_id' => $user->id,
                'role_in_board' => 'admin',
                'isactive' => '1',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Add selected members
            $memberIds = $request->input('member_ids');
            if (!empty($memberIds)) {
                $memberIdArray = is_array($memberIds) ? $memberIds : array_filter(explode(',', $memberIds));
                foreach ($memberIdArray as $memberId) {
                    $memberId = (int) $memberId;
                    if ($memberId && $memberId !== $user->id) {
                        $memberExists = User::where('id', $memberId)->where('isactive', '1')->exists();
                        if ($memberExists) {
                            DB::table('board_user')->insert([
                                'board_id' => $board->id,
                                'user_id' => $memberId,
                                'role_in_board' => 'member',
                                'isactive' => '1',
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);
                        }
                    }
                }
            }

            // Log activity
            Activity::create([
                'user_id' => $user->id,
                'user_create' => $currentUsername,
                'board_id' => $board->id,
                'action' => 'board_created',
                'field_name' => 'Board MIS',
                'new_value' => $board->title,
                'isactive' => '1'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Board MIS berhasil dibuat',
                'board' => $board
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating MIS board: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat board'
            ], 500);
        }
    }

    /**
     * Archive a MIS Board
     */
    public function archiveBoard($boardId)
    {
        try {
            $board = Board::where('id', $boardId)
                ->where('enable_mis', true)
                ->where('isactive', '1')
                ->firstOrFail();

            $currentUsername = session('username');

            $board->update([
                'isactive' => '0',
                'user_update' => $currentUsername
            ]);

            // Log activity
            Activity::create([
                'user_id' => User::find($currentUsername)->id ?? null,
                'user_create' => $currentUsername,
                'board_id' => $board->id,
                'action' => 'board_archived',
                'field_name' => 'Board MIS',
                'new_value' => $board->title,
                'isactive' => '1'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Board "' . $board->title . '" berhasil diarsipkan'
            ]);
        } catch (\Exception $e) {
            Log::error('Error archiving MIS board: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengarsipkan board'
            ], 500);
        }
    }

    /**
     * Create a new List in MIS Board
     */
    private function createList(Request $request)
    {
        try {
            $request->validate([
                'list_title' => 'required|string|max:255',
                'board_id' => 'required|exists:boards,id'
            ]);

            $currentUsername = session('username');
            $user = User::find($currentUsername);

            // Get max position
            $maxPosition = BoardList::where('board_id', $request->board_id)
                ->where('isactive', '1')
                ->max('position') ?? 0;

            $list = BoardList::create([
                'board_id' => $request->board_id,
                'title' => $request->list_title,
                'position' => $maxPosition + 1,
                'isactive' => '1',
                'user_create' => $currentUsername
            ]);

            // Log activity
            Activity::create([
                'user_id' => $user->id,
                'user_create' => $currentUsername,
                'board_id' => $request->board_id,
                'list_id' => $list->id,
                'action' => 'list_created',
                'field_name' => 'Mentor',
                'new_value' => $list->title,
                'isactive' => '1'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mentor berhasil ditambahkan',
                'list' => $list
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating list: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan mentor'
            ], 500);
        }
    }

    /**
     * Create a new Card (Intern) in MIS Board
     */
    private function createCard(Request $request)
    {
        try {
            $request->validate([
                'card_title' => 'required|string|max:255',
                'list_id' => 'required|exists:lists,id',
                'card_color' => 'nullable|string|in:' . implode(',', self::CARD_COLOR_OPTIONS),
            ]);

            $currentUsername = session('username');
            $user = User::find($currentUsername);

            $list = BoardList::findOrFail($request->list_id);

            // Get max position
            $maxPosition = Card::where('list_id', $request->list_id)
                ->where('isactive', '1')
                ->max('position') ?? 0;

            $card = Card::create([
                'list_id' => $request->list_id,
                'title' => $request->card_title,
                'card_color' => $this->normalizeCardColor($request->get('card_color')),
                'position' => $maxPosition + 1,
                'isactive' => '1',
                'user_create' => $currentUsername
            ]);

            // Log activity
            Activity::create([
                'user_id' => $user->id,
                'user_create' => $currentUsername,
                'board_id' => $list->board_id,
                'list_id' => $list->id,
                'card_id' => $card->id,
                'action' => 'card_created',
                'field_name' => 'Intern',
                'new_value' => $card->title,
                'isactive' => '1'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Intern berhasil ditambahkan',
                'card' => $card
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating card: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan intern'
            ], 500);
        }
    }

    /**
     * Get card details for modal
     */
    public function getCard($cardId)
    {
        try {
            $card = Card::with([
                'list' => fn($q) => $q->select('id', 'board_id', 'title'),
                'list.board' => fn($q) => $q->select('id', 'title', 'enable_mis'),
                'users',
                'attachments' => fn($q) => $q->where('isactive', '1'),
                'customFields' => fn($q) => $q->where('isactive', '1'),
                'internTasks' => fn($q) => $q->orderBy('deadline')
            ])
            ->where('id', $cardId)
            ->where('isactive', '1')
            ->first();

            if (!$card) {
                return response()->json([
                    'success' => false,
                    'message' => 'Card tidak ditemukan'
                ], 404);
            }

            // Load activities for this card
            $activities = Activity::where('card_id', $card->id)
                ->where('isactive', '1')
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();

            $cardData = $card->toArray();
            $cardData['activities'] = $activities;

            return response()->json([
                'success' => true,
                'card' => $cardData
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting card: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data card'
            ], 500);
        }
    }

    // ==================== INTERN TASK METHODS ====================

    /**
     * Get intern tasks for a card
     */
    public function getInternTasks($cardId)
    {
        try {
            $tasks = InternTask::where('card_id', $cardId)
                ->orderBy('deadline')
                ->get();

            return response()->json([
                'success' => true,
                'tasks' => $tasks
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting intern tasks: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data tugas'
            ], 500);
        }
    }

    /**
     * Store a new intern task
     */
    public function storeTask(Request $request)
    {
        try {
            $request->validate([
                'board_id' => 'required|exists:boards,id',
                'list_id' => 'required|exists:lists,id',
                'card_id' => 'required|exists:cards,id',
                'website' => 'nullable|string|max:255',
                'uraian' => 'nullable|string',
                'deadline' => 'nullable|date',
                'status' => 'required|in:belum,dikerjakan,selesai,tertunda',
                'catatan' => 'nullable|string'
            ]);

            $currentUsername = session('username');
            $user = User::find($currentUsername);

            // Map status to database enum value
            $dbStatus = $this->statusMap[$request->status] ?? 'Belum Mulai';

            $task = InternTask::create([
                'board_id' => $request->board_id,
                'list_id' => $request->list_id,
                'card_id' => $request->card_id,
                'website' => $request->website,
                'uraian' => $request->uraian,
                'deadline' => $request->deadline,
                'status' => $dbStatus,
                'catatan' => $request->catatan
            ]);

            // Log activity
            Activity::create([
                'user_id' => $user->id ?? null,
                'user_create' => $currentUsername,
                'board_id' => $request->board_id,
                'list_id' => $request->list_id,
                'card_id' => $request->card_id,
                'action' => 'intern_task_created',
                'field_name' => 'Tugas Intern',
                'new_value' => $task->website ?: 'Tugas',
                'isactive' => '1'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil ditambahkan',
                'task' => $task
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating intern task: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan tugas'
            ], 500);
        }
    }

    /**
     * Update an intern task
     */
    public function updateTask(Request $request, $taskId)
    {
        try {
            $task = InternTask::findOrFail($taskId);

            $request->validate([
                'website' => 'nullable|string|max:255',
                'uraian' => 'nullable|string',
                'deadline' => 'nullable|date',
                'status' => 'required|in:belum,dikerjakan,selesai,tertunda',
                'catatan' => 'nullable|string'
            ]);

            $currentUsername = session('username');
            $user = User::find($currentUsername);

            $oldStatus = $task->status;
            
            // Map status to database enum value
            $dbStatus = $this->statusMap[$request->status] ?? 'Belum Mulai';
            
            $task->update([
                'website' => $request->website,
                'uraian' => $request->uraian,
                'deadline' => $request->deadline,
                'status' => $dbStatus,
                'catatan' => $request->catatan
            ]);

            // Log activity if status changed
            if ($oldStatus !== $dbStatus) {
                Activity::create([
                    'user_id' => $user->id ?? null,
                    'user_create' => $currentUsername,
                    'board_id' => $task->board_id,
                    'list_id' => $task->list_id,
                    'card_id' => $task->card_id,
                    'action' => 'intern_task_updated',
                    'field_name' => 'Status Tugas',
                    'old_value' => $oldStatus,
                    'new_value' => $dbStatus,
                    'isactive' => '1'
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil diupdate',
                'task' => $task
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error updating intern task: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate tugas'
            ], 500);
        }
    }

    /**
     * Delete an intern task
     */
    public function deleteTask($taskId)
    {
        try {
            $task = InternTask::findOrFail($taskId);

            $currentUsername = session('username');
            $user = User::find($currentUsername);

            // Log activity before delete
            Activity::create([
                'user_id' => $user->id ?? null,
                'user_create' => $currentUsername,
                'board_id' => $task->board_id,
                'list_id' => $task->list_id,
                'card_id' => $task->card_id,
                'action' => 'intern_task_deleted',
                'field_name' => 'Tugas Intern',
                'old_value' => $task->website ?: 'Tugas',
                'isactive' => '1'
            ]);

            $task->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil dihapus'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting intern task: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus tugas'
            ], 500);
        }
    }

    /**
     * Get lists by board (for dropdown)
     */
    public function getListsByBoard($boardId)
    {
        try {
            $lists = BoardList::where('board_id', $boardId)
                ->where('isactive', '1')
                ->orderBy('position')
                ->get(['id', 'title']);

            return response()->json([
                'success' => true,
                'lists' => $lists
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar list'
            ], 500);
        }
    }

    /**
     * Get cards by list (for dropdown)
     */
    public function getCardsByList($listId)
    {
        try {
            $cards = Card::where('list_id', $listId)
                ->where('isactive', '1')
                ->orderBy('position')
                ->get(['id', 'title']);

            return response()->json([
                'success' => true,
                'cards' => $cards
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar card'
            ], 500);
        }
    }

    /**
     * Update (dispatcher for AJAX actions)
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
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }

        $boardQuery = Board::where('enable_mis', true);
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
     * Update board details
     */
    private function updateBoard(Request $request, $data)
    {
        try {
            $currentUsername = session('username');
            $user = User::find($currentUsername);
            $userId = $user->id;
            $isSuperAdmin = $this->isSuperAdmin($user);
            $boardId = $request->get('board_id');

            $board = Board::where('enable_mis', true)->findOrFail($boardId);

            $board->update([
                'title' => $request->get('title'),
                'user_update' => $currentUsername,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Board updated successfully',
                'board' => $board
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating board: ' . $e->getMessage()
            ], 500);
        }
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
            'field' => 'required|string|in:title,description,due_date,card_color,members,attachments,custom_fields',
            'value' => 'nullable',
        ]);

        try {
            $cardQuery = Card::query();
            if (!$isSuperAdmin) {
                $cardQuery->whereHas('list.board.users', fn($query) => $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1'));
            }
            $card = $cardQuery->findOrFail($cardId);

            $oldValue = in_array($field, ['title', 'description', 'due_date', 'card_color']) ? $card->{$field} : null;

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

                case 'card_color':
                    $request->validate(['value' => 'nullable|string|in:' . implode(',', self::CARD_COLOR_OPTIONS)]);
                    $card->update([
                        'card_color' => $this->normalizeCardColor(is_string($value) ? trim($value) : null),
                        'user_update' => $currentUsername,
                    ]);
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

                        foreach ($memberIdArray as $memberId) {
                            if ($validMembers->has($memberId)) {
                                $attachData[$memberId] = [
                                    'isactive' => '1',
                                    'user_create' => $currentUsername,
                                    'user_update' => $currentUsername,
                                ];
                            }
                        }

                        if (!empty($attachData)) {
                            $card->users()->attach($attachData);
                        }
                    }
                    break;

                case 'attachments':
                    $existingAttachments = $card->attachments()
                        ->where('isactive', '1')
                        ->get()
                        ->keyBy('id');

                    $processedIds = [];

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

                    foreach ($value as $fieldItem) {
                        if (!isset($fieldItem['name']) || !isset($fieldItem['type'])) {
                            continue;
                        }

                        if (isset($fieldItem['id']) && $fieldItem['id']) {
                            $customFieldId = $fieldItem['id'];
                            $processedIds[] = $customFieldId;

                            $existingField = $existingCustomFields->get($customFieldId);
                            if ($existingField) {
                                $existingField->update([
                                    'field_name' => $fieldItem['name'],
                                    'field_type' => $fieldItem['type'],
                                    'field_value' => $fieldItem['value'] ?? null,
                                    'user_update' => $currentUsername,
                                ]);
                            }
                        } else {
                            $newCustomField = $card->customFields()->create([
                                'field_name' => $fieldItem['name'],
                                'field_type' => $fieldItem['type'],
                                'field_value' => $fieldItem['value'] ?? null,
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
     * Move a card within or between lists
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

        $targetList = BoardList::find($newListId);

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

        $targetBoardQuery = Board::where('enable_mis', true);
        if (!$isSuperAdmin) {
            $targetBoardQuery->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            });
        }
        $targetBoard = $targetBoardQuery->findOrFail($targetBoardId);

        $targetList = BoardList::where('id', $targetListId)
            ->where('board_id', $targetBoardId)
            ->where('isactive', '1')
            ->firstOrFail();

        if ($oldBoard->id === $targetBoard->id) {
            return response()->json([
                'success' => false,
                'message' => 'Card already in this board. Use move card to list instead.'
            ], 400);
        }

        $maxPosition = Card::where('list_id', $targetListId)
            ->where('isactive', '1')
            ->max('position') ?? 0;

        $card->list_id = $targetListId;
        $card->position = $maxPosition + 1;
        $card->user_update = $currentUsername;
        $card->save();

        Activity::create([
            'action' => 'card_moved_to_board',
            'description' => "memindahkan card \"{$card->title}\" dari board \"{$oldBoard->title}\" ke board \"{$targetBoard->title}\" (list: {$targetList->title})",
            'card_id' => $card->id,
            'board_id' => $targetBoard->id,
            'user_id' => $userId,
            'user_create' => $currentUsername,
            'isactive' => '1',
        ]);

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

        $targetBoardQuery = Board::where('enable_mis', true);
        if (!$isSuperAdmin) {
            $targetBoardQuery->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            });
        }
        $targetBoard = $targetBoardQuery->findOrFail($targetBoardId);

        $targetList = BoardList::where('id', $targetListId)
            ->where('board_id', $targetBoardId)
            ->where('isactive', '1')
            ->firstOrFail();

        $maxPosition = Card::where('list_id', $targetListId)
            ->where('isactive', '1')
            ->max('position') ?? 0;

        $movedCards = [];
        $errors = [];

        foreach ($cardIds as $cardId) {
            try {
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

                $oldBoard = $card->list->board;

                if ($oldBoard->id === $targetBoard->id) {
                    $errors[] = "Card \"{$card->title}\" sudah berada di board ini";
                    continue;
                }

                $maxPosition++;
                $card->list_id = $targetListId;
                $card->position = $maxPosition;
                $card->user_update = $currentUsername;
                $card->save();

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

        $targetBoardQuery = Board::where('enable_mis', true);
        if (!$isSuperAdmin) {
            $targetBoardQuery->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            });
        }
        $targetBoard = $targetBoardQuery->findOrFail($targetBoardId);

        $targetList = BoardList::where('id', $targetListId)
            ->where('board_id', $targetBoardId)
            ->where('isactive', '1')
            ->firstOrFail();

        $maxPosition = Card::where('list_id', $targetListId)
            ->where('isactive', '1')
            ->max('position') ?? 0;

        $copiedCards = [];
        $errors = [];

        foreach ($cardIds as $cardId) {
            try {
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
                    $isTargetBoardMember = DB::table('board_user')
                        ->where('board_id', $targetBoardId)
                        ->where('user_id', $cardUser->id)
                        ->where('isactive', '1')
                        ->exists();

                    if ($isTargetBoardMember) {
                        $newCard->users()->attach($cardUser->id, ['isactive' => '1']);
                    }
                }

                // Copy comments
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

                // Copy attachments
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

                // Copy custom fields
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
        ]);
    }

    /**
     * Move a list to a different position or board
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

        $boardQuery = Board::where('enable_mis', true);

        if (!$isSuperAdmin) {
            $boardQuery->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            });
        }

        $targetBoard = $boardQuery->findOrFail($newBoardId);

        $oldBoardId = (int) $list->board_id;
        $newBoardId = (int) $newBoardId;

        if (!$isSuperAdmin) {
            $userRole = DB::table('board_user')
                ->where('board_id', $newBoardId)
                ->where('user_id', $userId)
                ->where('isactive', '1')
                ->value('role_in_board');

            if (!$userRole || strtolower($userRole) !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only board admins can move lists'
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
     * Manage board members (add/remove)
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

            $board = Board::where('enable_mis', true)->find($boardId);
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

            $userName = trim("{$user->firstname} {$user->lastname}") ?: $user->username;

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

                    Cache::forget("board_admins_{$boardId}");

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

                    $cardIds = DB::table('cards')
                        ->join('lists', 'cards.list_id', '=', 'lists.id')
                        ->where('lists.board_id', $boardId)
                        ->where('cards.isactive', '1')
                        ->pluck('cards.id');

                    if ($cardIds->isNotEmpty()) {
                        DB::table('card_user')
                            ->whereIn('card_id', $cardIds)
                            ->where('user_id', $userId)
                            ->delete();
                    }

                    Cache::forget("board_admins_{$boardId}");

                    return response()->json([
                        'success' => true,
                        'message' => 'User removed from board successfully'
                    ]);

                case 'set_role':
                    DB::table('board_user')
                        ->where('board_id', $boardId)
                        ->where('user_id', $userId)
                        ->update([
                            'role_in_board' => $role,
                            'updated_at' => now()
                        ]);

                    Cache::forget("board_admins_{$boardId}");

                    return response()->json([
                        'success' => true,
                        'message' => 'User role updated successfully'
                    ]);

                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid action'
                    ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Error managing board member: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get board members with pagination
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

            $boardQuery = Board::where('enable_mis', true);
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
            return response()->json([
                'success' => false,
                'message' => 'Error fetching board members: ' . $e->getMessage()
            ], 500);
        }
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
}
