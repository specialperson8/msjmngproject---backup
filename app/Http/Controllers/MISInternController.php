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

        $data['available_users'] = collect([]);
        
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

        $board = $boardQuery->find($id);

        if (!$board) {
            abort(404, 'Board tidak ditemukan atau MIS tidak diaktifkan');
        }

        $data['board'] = $board;
        $data['lists'] = $board->lists;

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
                    ->where('board_user.isactive', '1')
                    ->where('board_user.role_in_board', 'admin');
            })
            ->orderBy('title', 'asc')
            ->get(['id', 'title']);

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
                'image_path' => 'nullable|string'
            ]);

            $currentUsername = session('username');
            $user = User::find($currentUsername);

            $board = Board::create([
                'title' => $request->title,
                'image_path' => $request->image_path ?? '#1e8c94',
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
                'list_id' => 'required|exists:lists,id'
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

            return response()->json([
                'success' => true,
                'card' => $card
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
}
