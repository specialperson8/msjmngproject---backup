<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\User;
use Illuminate\Http\Request;

class ArchivesController extends Controller
{
    /**
     * Check if user is super admin.
     */
    private function isSuperAdmin($user)
    {
        return $user && $user->idroles === 'admins';
    }

    /**
     * Display a listing of archived boards.
     */
    public function index($data)
    {
        // Get current user using session (same as PageController)
        $currentUsername = session('username');
        $user = User::find($currentUsername);
        $userId = $user->id;
        $isSuperAdmin = $this->isSuperAdmin($user);

        // Get archived boards (boards where isactive = '0')
        $query = Board::where('isactive', '0');

        // Non-admin: only show boards where user is a member
        if (!$isSuperAdmin) {
            $query->whereHas('users', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            });
        }

        $data['archived_boards'] = $query->orderBy('updated_at', 'desc')->get();

                $data["current_user_id"]=$userId;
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
        $isSuperAdmin = $this->isSuperAdmin($user);

        // Get the board ID from the data array
        $id = $data['idencrypt'];

        // Find the archived board and ensure user has access
        $boardQuery = Board::where('isactive', '0')
            ->with([
                'lists' => function ($query) {
                    $query->where('isactive', '1')->orderBy('position', 'asc');
                },
                'lists.cards' => function ($query) {
                    $query->where('isactive', '1')->orderBy('position', 'asc');
                },
            ]);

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

        // Get available users for the board
        $data['available_users'] = $data['board']->users->map(function ($u) {
            return [
                'id' => $u->id,
                'name' => $u->fullname ?? $u->username,
                'email' => $u->email,
                'image' => $u->image ?? '',
            ];
        });

        // AJAX: Get card data
        if (request()->ajax() && request()->has('card_id')) {
            return $this->getCard(request());
        }
        $data["current_user_id"]=$userId;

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
        $isSuperAdmin = $this->isSuperAdmin($user);
        $boardId = $request->get('board_id');

        // Validate input
        $request->validate([
            'board_id' => 'required|integer|exists:boards,id',
        ]);

        // Find the archived board and ensure user has access
        $boardQuery = Board::where('isactive', '0');

        if (!$isSuperAdmin) {
            $boardQuery->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            });
        }

        $board = $boardQuery->findOrFail($boardId);

        // Restore the board
        $board->update([
            'isactive' => '1',
            'user_update' => $currentUsername,
        ]);

        // Notify other board members about board restoration (excluding the restorer)
        $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
            $query->where('board_id', $boardId)
                ->where('board_user.isactive', '1');
        })->where('id', '!=', $userId)->get();

        foreach ($boardMembers as $member) {
            NotificationsController::createNotification(
                $member->id,
                'board_restored',
                $user->firstname . ' ' . $user->lastname . ' telah mengembalikan board "' . $board->title . '"',
                $board->id
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Board restored successfully',
            'board' => [
                'id' => $board->id,
                'title' => $board->title,
            ],
        ]);
    }

    /**
     * Get card data for modal display (for archived boards)
     */
    public function getCard(Request $request)
    {
        // Get current user using session
        $currentUsername = session('username');
        $user = User::find($currentUsername);
        $userId = $user->id;
        $isSuperAdmin = $this->isSuperAdmin($user);
        $cardId = $request->get('card_id');

        // Find the card and ensure user has access through archived board membership
        $cardQuery = \App\Models\Card::with([
            'list.board',
            'users' => function ($query) {
                $query->wherePivot('isactive', '1');
            },
            'comments' => function ($query) {
                $query->with('user')
                    ->where('isactive', '1')
                    ->orderBy('created_at', 'desc');
            },
            'attachments' => function ($query) {
                $query->where('isactive', '1');
            },
            'customFields' => function ($query) {
                $query->select('id', 'card_id', 'name', 'type', 'value', 'created_at', 'isactive')
                    ->where('isactive', '1')
                    ->orderBy('created_at', 'asc');
            },
            'activities' => function ($query) {
                $query->with('user')
                    ->where('isactive', '1')
                    ->orderBy('created_at', 'desc');
            },
        ]);

        if (!$isSuperAdmin) {
            $cardQuery->whereHas('list.board', function ($query) use ($userId) {
                $query->where('isactive', '0')
                    ->whereHas('users', function ($q) use ($userId) {
                        $q->where('user_id', $userId)
                            ->where('board_user.isactive', '1');
                    });
            });
        } else {
            $cardQuery->whereHas('list.board', function ($query) {
                $query->where('isactive', '0');
            });
        }

        $card = $cardQuery->findOrFail($cardId);

        // Determine priority based on due date
        $priority = 'normal';
        $priorityColor = 'blue';
        $priorityText = 'NORMAL';
        $daysUntilDue = null;

        if ($card->due_date) {
            $dueDate = \Carbon\Carbon::parse($card->due_date);
            $now = \Carbon\Carbon::now();
            $daysUntilDue = $now->diffInDays($dueDate, false);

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

        // Check if user is board admin or card creator
        $board = $card->list->board;
        $isAdmin = $board->users()
            ->wherePivot('user_id', $userId)
            ->wherePivot('role_in_board', 'admin')
            ->wherePivot('isactive', '1')
            ->exists();
        
        $isCreator = ($card->user_create_id == $userId);
        $canEdit = false; // Users cannot edit archived cards

        return response()->json([
            'success' => true,
            'card' => [
                'id' => $card->id,
                'title' => $card->title,
                'description' => $card->description,
                'user_create' => $card->user_create,
                'due_date' => $card->due_date ? $card->due_date->format('Y-m-d') : null,
                'created_at' => $card->created_at->format('Y-m-d'),
                'comments' => $card->comments
                    ->where('isactive', '1')
                    ->map(function ($comment) {
                        return [
                            'id' => $comment->id,
                            'content' => $comment->content,
                            'created_at' => $comment->created_at,
                            'user_create' => $comment->user_create,
                            'user' => $comment->user ? [
                                'id' => $comment->user->id,
                                'name' => trim($comment->user->firstname.' '.$comment->user->lastname),
                                'email' => $comment->user->email,
                                'image' => $comment->user->image ? asset('storage/'.$comment->user->image) : asset('assets/img/team-2.jpg'),
                            ] : null,
                        ];
                    }),
                'attachments' => $card->attachments
                    ->where('isactive', '1')
                    ->map(function ($att) {
                        return [
                            'id' => $att->id,
                            'path' => $att->type === 'link'
                                ? $att->file_path
                                : asset('storage/'.$att->file_path),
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
                    ->map(function ($activity) {
                        $details = $activity->details ?? $activity->data ?? '{}';
                        if (is_string($details)) {
                            $details = json_decode($details, true) ?? [];
                        }

                        return [
                            'id' => $activity->id,
                            'action' => $activity->action,
                            'description' => $activity->description,
                            'details' => $details,
                            'created_at' => $activity->created_at,
                            'user_create' => $activity->user_create,
                            'user' => $activity->user ? [
                                'id' => $activity->user->id,
                                'name' => trim($activity->user->firstname.' '.$activity->user->lastname),
                                'email' => $activity->user->email,
                                'image' => $activity->user->image ? asset('storage/'.$activity->user->image) : asset('assets/img/team-2.jpg'),
                            ] : null,
                        ];
                    }),
                'members' => $card->users->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => trim($user->firstname.' '.$user->lastname),
                        'email' => $user->email,
                        'image' => $user->image ? asset('storage/'.$user->image) : asset('storage/noimage.png'),
                    ];
                }),
                'list_title' => $card->list->title,
                'board_title' => $card->list->board->title,
                'priority' => $priority,
                'priority_color' => $priorityColor,
                'priority_text' => $priorityText,
                'days_until_due' => $card->due_date ? $daysUntilDue : null,
                'can_edit' => $canEdit,
                'is_admin' => $isAdmin,
                'is_creator' => $isCreator,
                'user_create_id' => $card->user_create_id,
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
        $isSuperAdmin = $this->isSuperAdmin($user);
        $boardId = $request->get('board_id');

        // Validate input
        $request->validate([
            'board_id' => 'required|integer|exists:boards,id',
        ]);

        // Find the archived board and ensure user has access
        $boardQuery = Board::where('isactive', '0');

        if (!$isSuperAdmin) {
            $boardQuery->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('board_user.isactive', '1');
            });
        }

        $board = $boardQuery->findOrFail($boardId);

        // Check if user is admin of the board (super admin always allowed)
        $isAdmin = $isSuperAdmin || $board->users()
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

        // Notify other board members about permanent deletion (excluding the deleter) BEFORE deleting
        $boardMembers = User::whereHas('boards', function ($query) use ($boardId) {
            $query->where('board_id', $boardId)
                ->where('board_user.isactive', '1');
        })->where('id', '!=', $userId)->get();

        foreach ($boardMembers as $member) {
            NotificationsController::createNotification(
                $member->id,
                'board_deleted',
                $user->firstname . ' ' . $user->lastname . ' telah menghapus permanen board "' . $boardTitle . '"',
                null // Board ID will be null since board is being deleted
            );
        }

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
        $card = \App\Models\Card::with('list')->findOrFail($request->get('card_id'));
        $card->isactive = '0';
        $card->save();

        // Get current user
        $currentUsername = session('username');
        $currentUser = User::where('username', $currentUsername)->first();
        
        // Get board_id from the card's list
        $boardId = $card->list->board_id;
        
        // Create notification for card members and board admins (excluding current user)
        $description = "mengarsipkan card \"{$card->title}\"";
        
        // Get card members
        $cardMembers = $card->users()->wherePivot('isactive', '1')->get();
        
        // Get board admins
        $boardAdmins = User::whereHas('boards', function ($query) use ($boardId) {
            $query->where('board_id', $boardId)
                ->where('board_user.role_in_board', 'admin')
                ->where('board_user.isactive', '1');
        })->get();
        
        // Combine and remove duplicates
        $recipients = $cardMembers->merge($boardAdmins)->unique('id');
        
        // Send notification to each recipient (excluding current user)
        foreach ($recipients as $recipient) {
            if ($recipient->id != $currentUser->id) {
                NotificationsController::createNotification(
                    $recipient->id,
                    'archive_card',
                    $description,
                    $boardId,
                    $card->id
                );
            }
        }

        return response()->json(['success' => true]);
    }

    // Restore Card
    public function restoreCard(Request $request)
    {
        $card = \App\Models\Card::with('list')->findOrFail($request->get('card_id'));
        $card->isactive = '1';
        $card->save();

        // Get current user
        $currentUsername = session('username');
        $currentUser = User::where('username', $currentUsername)->first();
        
        // Get board_id from the card's list
        $boardId = $card->list->board_id;
        
        // Create notification for card members and board admins (excluding current user)
        $description = "mengembalikan card \"{$card->title}\"";
        
        // Get card members
        $cardMembers = $card->users()->wherePivot('isactive', '1')->get();
        
        // Get board admins
        $boardAdmins = User::whereHas('boards', function ($query) use ($boardId) {
            $query->where('board_id', $boardId)
                ->where('board_user.role_in_board', 'admin')
                ->where('board_user.isactive', '1');
        })->get();
        
        // Combine and remove duplicates
        $recipients = $cardMembers->merge($boardAdmins)->unique('id');
        
        // Send notification to each recipient (excluding current user)
        foreach ($recipients as $recipient) {
            if ($recipient->id != $currentUser->id) {
                NotificationsController::createNotification(
                    $recipient->id,
                    'restore_card',
                    $description,
                    $boardId,
                    $card->id
                );
            }
        }

        return response()->json(['success' => true]);
    }

    // Delete Card Permanently
    public function deleteCard(Request $request)
    {
        $card = \App\Models\Card::with('list')->findOrFail($request->get('card_id'));
        
        // Store card details before deletion
        $cardTitle = $card->title;
        $cardBoardId = $card->list->board_id;
        $cardId = $card->id;
        
        // Get current user
        $currentUsername = session('username');
        $currentUser = User::where('username', $currentUsername)->first();
        
        // Get card members before deletion
        $cardMembers = $card->users()->wherePivot('isactive', '1')->get();
        
        // Get board admins
        $boardAdmins = User::whereHas('boards', function ($query) use ($cardBoardId) {
            $query->where('board_id', $cardBoardId)
                ->where('board_user.role_in_board', 'admin')
                ->where('board_user.isactive', '1');
        })->get();
        
        // Combine and remove duplicates
        $recipients = $cardMembers->merge($boardAdmins)->unique('id');
        
        // Delete the card
        $card->delete();
        
        // Send notification to each recipient (excluding current user)
        $description = "menghapus permanen card \"{$cardTitle}\"";
        foreach ($recipients as $recipient) {
            if ($recipient->id != $currentUser->id) {
                NotificationsController::createNotification(
                    $recipient->id,
                    'delete_card',
                    $description,
                    $cardBoardId,
                    null // Card is deleted, so no card_id
                );
            }
        }

        return response()->json(['success' => true]);
    }

    // Archive List
    public function archiveList(Request $request)
    {
        $list = \App\Models\BoardList::findOrFail($request->get('list_id'));
        $list->isactive = '0';
        $list->save();

        // Get current user
        $currentUsername = session('username');
        $currentUser = User::where('username', $currentUsername)->first();
        
        // Create notification for all board members (excluding current user)
        $description = "mengarsipkan list \"{$list->title}\"";
        
        // Get all board members
        $boardMembers = User::whereHas('boards', function ($query) use ($list) {
            $query->where('board_id', $list->board_id)
                ->where('board_user.isactive', '1');
        })->get();
        
        // Send notification to each board member (excluding current user)
        foreach ($boardMembers as $member) {
            if ($member->id != $currentUser->id) {
                NotificationsController::createNotification(
                    $member->id,
                    'archive_list',
                    $description,
                    $list->board_id
                );
            }
        }

        return response()->json(['success' => true]);
    }

    // Restore List
    public function restoreList(Request $request)
    {
        $list = \App\Models\BoardList::findOrFail($request->get('list_id'));
        $list->isactive = '1';
        $list->save();

        // Get current user
        $currentUsername = session('username');
        $currentUser = User::where('username', $currentUsername)->first();
        
        // Create notification for all board members (excluding current user)
        $description = "mengembalikan list \"{$list->title}\"";
        
        // Get all board members
        $boardMembers = User::whereHas('boards', function ($query) use ($list) {
            $query->where('board_id', $list->board_id)
                ->where('board_user.isactive', '1');
        })->get();
        
        // Send notification to each board member (excluding current user)
        foreach ($boardMembers as $member) {
            if ($member->id != $currentUser->id) {
                NotificationsController::createNotification(
                    $member->id,
                    'restore_list',
                    $description,
                    $list->board_id
                );
            }
        }

        return response()->json(['success' => true]);
    }

    // Delete List Permanently
    public function deleteList(Request $request)
    {
        $list = \App\Models\BoardList::findOrFail($request->get('list_id'));
        
        // Store list details before deletion
        $listTitle = $list->title;
        $listBoardId = $list->board_id;
        
        // Get current user
        $currentUsername = session('username');
        $currentUser = User::where('username', $currentUsername)->first();
        
        // Get all board members
        $boardMembers = User::whereHas('boards', function ($query) use ($listBoardId) {
            $query->where('board_id', $listBoardId)
                ->where('board_user.isactive', '1');
        })->get();
        
        // Delete the list
        $list->delete();
        
        // Send notification to each board member (excluding current user)
        $description = "menghapus permanen list \"{$listTitle}\"";
        foreach ($boardMembers as $member) {
            if ($member->id != $currentUser->id) {
                NotificationsController::createNotification(
                    $member->id,
                    'delete_list',
                    $description,
                    $listBoardId
                );
            }
        }

        return response()->json(['success' => true]);
    }
}