<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\User;
use Illuminate\Http\Request;

class ArchivesController extends Controller
{
    /**
     * Display a listing of archived boards.
     */
    public function index($data)
    {
        // Get current user using session (same as PageController)
        $currentUsername = session('username');
        $user = User::find($currentUsername);
        $userId = $user->id;

        // Get archived boards (boards where isactive = '0')
        $data['archived_boards'] = Board::where('isactive', '0')
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        return view($data['url'], $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($data)
    {
        // Handle AJAX request for restoring a board
        if (request()->ajax() && request()->has('action') && request()->get('action') === 'restore') {
            return $this->restoreBoard(request());
        }

        // Handle AJAX request for permanently deleting a board
        if (request()->ajax() && request()->has('action') && request()->get('action') === 'delete_permanent') {
            return $this->deletePermanent(request());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($data)
    {
        // Get current user using session (same as PageController)
        $currentUsername = session('username');
        $user = User::find($currentUsername);
        $userId = $user->id;

        // Get the board ID from the data array
        $id = $data['idencrypt'];

        // Find the archived board and ensure user has access
        $data['board'] = Board::where('isactive', '0')
            ->with([
                'lists' => function ($query) {
                    $query->where('isactive', '1')->orderBy('position', 'asc');
                },
                'lists.cards' => function ($query) {
                    $query->where('isactive', '1')->orderBy('position', 'asc');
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

        return view($data['url'], $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($data)
    {
        // Handle AJAX request for restoring a board
        if (request()->ajax() && request()->has('action') && request()->get('action') === 'restore') {
            return $this->restoreBoard(request());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Handle permanent deletion of archived board
        return $this->deletePermanent(new Request(['board_id' => $id]));
    }

    /**
     * Restore an archived board
     */
    public function restoreBoard(Request $request)
    {
        // Get current user using session (same as PageController)
        $currentUsername = session('username');
        $user = User::find($currentUsername);
        $userId = $user->id;
        $boardId = $request->get('board_id');

        // Validate input
        $request->validate([
            'board_id' => 'required|integer|exists:boards,id',
        ]);

        // Find the archived board and ensure user has access
        $board = Board::where('isactive', '0')
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            })
            ->findOrFail($boardId);

        // Restore the board
        $board->update([
            'isactive' => '1',
            'user_update' => $currentUsername,
        ]);

        // Create notification for board restore
        NotificationsController::createNotification(
            $userId,
            'board_restored',
            'You restored board "'.$board->title.'"',
            $board->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Board restored successfully',
            'board' => [
                'id' => $board->id,
                'title' => $board->title,
            ],
        ]);
    }

    public function cardDetail($id)
    {
        $card = \App\Models\Card::with(['list', 'comments.user', 'attachments'])->find($id);

        if (! $card) {
            return response()->json(['success' => false, 'message' => 'Card not found']);
        }

        return response()->json([
            'success' => true,
            'card' => [
                'id' => $card->id,
                'title' => $card->title,
                'description' => $card->description,
                'user_create' => $card->user_create,
                'due_date' => $card->due_date ? \Carbon\Carbon::parse($card->due_date)->format('d M Y') : null,
                'list_title' => $card->list->title ?? null,
                'comments' => $card->comments->map(function ($c) {
                    return [
                        'id' => $c->id,
                        'user' => $c->user->fullname ?? $c->user->username,
                        'content' => $c->content,
                        'created_at' => $c->created_at->diffForHumans(),
                    ];
                }),
                'attachments' => $card->attachments->map(function ($a) {
                    return [
                        'id' => $a->id,
                        'filename' => $a->filename,
                        'url' => asset('storage/'.$a->path),
                        'created_at' => $a->created_at->diffForHumans(),
                    ];
                }),
                'comments_count' => $card->comments->count(),
                'attachments_count' => $card->attachments->count(),
            ],
        ]);
    }

    /**
     * Permanently delete an archived board
     */
    public function deletePermanent(Request $request)
    {
        // Get current user using session (same as PageController)
        $currentUsername = session('username');
        $user = User::find($currentUsername);
        $userId = $user->id;
        $boardId = $request->get('board_id');

        // Validate input
        $request->validate([
            'board_id' => 'required|integer|exists:boards,id',
        ]);

        // Find the archived board and ensure user has access
        $board = Board::where('isactive', '0')
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            })
            ->findOrFail($boardId);

        // Check if user is admin of the board
        $isAdmin = $board->users()
            ->wherePivot('user_id', $userId)
            ->wherePivot('role_in_board', 'admin')
            ->wherePivot('isactive', '1')
            ->exists();

        if (! $isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Only board admins can permanently delete boards',
            ], 403);
        }

        // Store board title for response
        $boardTitle = $board->title;

        // Create notification for permanent delete before deleting the board
        NotificationsController::createNotification(
            $userId,
            'board_deleted',
            'You permanently deleted board "'.$boardTitle.'"',
            null // Board ID will be null since board is being deleted
        );

        // Permanently delete the board (this will cascade delete lists and cards)
        $board->delete();

        return response()->json([
            'success' => true,
            'message' => 'Board "'.$boardTitle.'" permanently deleted',
            'board_id' => $boardId,
        ]);
    }

    // Archive Card
    public function archiveCard(Request $request)
    {
        $card = \App\Models\Card::findOrFail($request->get('card_id'));
        $card->isactive = '0';
        $card->save();

        return response()->json(['success' => true]);
    }

    // Restore Card
    public function restoreCard(Request $request)
    {
        $card = \App\Models\Card::findOrFail($request->get('card_id'));
        $card->isactive = '1';
        $card->save();

        return response()->json(['success' => true]);
    }

    // Delete Card Permanently
    public function deleteCard(Request $request)
    {
        $card = \App\Models\Card::findOrFail($request->get('card_id'));
        $card->delete();

        return response()->json(['success' => true]);
    }

    // Archive List
    public function archiveList(Request $request)
    {
        $list = \App\Models\BoardList::findOrFail($request->get('list_id'));
        $list->isactive = '0';
        $list->save();

        return response()->json(['success' => true]);
    }

    // Restore List
    public function restoreList(Request $request)
    {
        $list = \App\Models\BoardList::findOrFail($request->get('list_id'));
        $list->isactive = '1';
        $list->save();

        return response()->json(['success' => true]);
    }

    // Delete List Permanently
    public function deleteList(Request $request)
    {
        $list = \App\Models\BoardList::findOrFail($request->get('list_id'));
        $list->delete();

        return response()->json(['success' => true]);
    }
}
