<?php

use App\Http\Controllers\ArchivesController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\BoardsController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Notifications\ActivityNotification;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
})->middleware('auth');
Route::get('/auth/{token}', [LoginController::class, 'auth'])->name('auth');
Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.perform');
Route::group(['middleware' => 'auth'], function () {
    Route::get('/profile', [PageController::class, 'profile'])->name('profile'); // view profile
    Route::post('/profile/update', [PageController::class, 'update'])->name('profile.update'); // update profle
    Route::get('/changepass', [PageController::class, 'changepass'])->name('changepass'); // view change password
    Route::post('/changepass/update', [PageController::class, 'changepass_update'])->name('changepass.update'); // update password
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Test route for search API
    Route::get('/test-search', function () {
        return view('test-search');
    })->name('test.search');

    // Special route for board archive
    Route::post('/boards/{id}/archive', [PageController::class, 'archive'])->name('boards.archive');

    // Special routes for card operations
    Route::post('/cards/{id}/archive', [PageController::class, 'archiveCard'])->name('cards.archive');
    Route::delete('/cards/{id}', [PageController::class, 'deleteCard'])->name('cards.delete');

    // Special route for notification delete
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationsController::class, 'deleteNotification'])->name('notifications.delete');

    // Special route for notification mark as read
    Route::post('/api/notifications/{id}/read', [\App\Http\Controllers\NotificationsController::class, 'markAsReadAPI'])->name('notifications.markAsRead');
    Route::get('/api/notifications/recent', [\App\Http\Controllers\NotificationsController::class, 'getRecentNotifications'])->name('notifications.recent');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationsController::class, 'markAllAsRead'])
        ->name('notifications.markAllRead');

    Route::get('/archives/card', [ArchivesController::class, 'getCard'])->name('archives.card.get'); // route view archived card

    Route::post('/archive/card', [ArchivesController::class, 'archiveCard']);
    Route::post('/restore/card', [ArchivesController::class, 'restoreCard']);
    Route::delete('/delete/card', [ArchivesController::class, 'deleteCard']);

    Route::post('/archive/list', [ArchivesController::class, 'archiveList']);
    Route::post('/restore/list', [ArchivesController::class, 'restoreList']);
    Route::delete('/delete/list', [ArchivesController::class, 'deleteList']);

  Route::post('/boards/upload-attachment', [BoardsController::class, 'uploadAttachment']); // route upload attachment
  Route::post('/boards/board-member', [BoardsController::class, 'manageBoardMember']); // route add, remove, set role board member
  Route::get('/boards/board-members', [BoardsController::class, 'getBoardMembersWithPagination'])->name('boards.members.paginated'); // route get board members with pagination
  Route::get('/boards/available-users', [BoardsController::class, 'getAvailableUsersForBoard'])->name('boards.available-users'); // route get available users to add to board

    // Special routes for comments
    Route::get('/boards/comments', [BoardsController::class, 'getComments'])->name('boards.comments.get');
    Route::post('/boards/comments', [BoardsController::class, 'createComment'])->name('boards.comments.store');
    Route::put('/boards/comments/{commentId}', [BoardsController::class, 'updateComment'])->name('boards.comments.update');
    Route::delete('/boards/comments/{commentId}', [BoardsController::class, 'deleteComment'])->name('boards.comments.delete');

    // Routes for comment replies and reactions
    Route::post('/boards/comments/replies', [BoardsController::class, 'createReply'])->name('boards.comments.replies.store');
    Route::put('/boards/comments/replies/{replyId}', [BoardsController::class, 'updateReply'])->name('boards.comments.replies.update');
    Route::delete('/boards/comments/replies/{replyId}', [BoardsController::class, 'deleteReply'])->name('boards.comments.replies.delete');
    Route::post('/boards/comments/reactions', [BoardsController::class, 'addReaction'])->name('boards.comments.reactions.add');
    Route::post('/boards/comments/reactions/remove', [BoardsController::class, 'removeReaction'])->name('boards.comments.reactions.remove');

    // Route for card reminder
    Route::post('/boards/cards/reminder', [BoardsController::class, 'updateReminder'])->name('boards.cards.reminder.update');

    // Route for mention autocomplete
    Route::get('/boards/members', [BoardsController::class, 'getMembersForMention'])->name('boards.members.mention');

    // API Routes for board and card operations (MUST be before catch-all routes)
    Route::get('/api/boards/{id}/members', [BoardsController::class, 'getBoardMembers'])->name('boards.members.get');
    Route::get('/api/cards/{id}', [BoardsController::class, 'getCardForModal'])->name('cards.modal');
    
    // Route for getting lists from a board (for move card modal)
    Route::get('/boards/{boardId}/lists', [BoardsController::class, 'getBoardLists'])->name('boards.lists.get');
    
    // Route for checking card members before copy
    Route::post('/boards/{boardId}/copy-check', [BoardsController::class, 'checkCopyCardMembers'])->name('boards.copy.check');

    // Route for copying a list
    Route::post('/boards/copy-list', [BoardsController::class, 'copyList'])->name('boards.copy-list');

    // Custom Fields Routes
    Route::post('/cards/custom-fields', [BoardsController::class, 'storeCustomField'])->name('cards.custom-fields.store');
    Route::put('/cards/custom-fields/{fieldId}', [BoardsController::class, 'updateCustomField'])->name('cards.custom-fields.update');
    Route::delete('/cards/custom-fields/{fieldId}', [BoardsController::class, 'deleteCustomField'])->name('cards.custom-fields.delete');
    Route::get('/cards/custom-fields/suggestions', [BoardsController::class, 'getCustomFieldSuggestions'])->name('cards.custom-fields.suggestions');

    // Board Export Route
    Route::post('/boards/export', [BoardsController::class, 'export'])->name('boards.export');

    // MIS Intern Routes (Admin only - dedicated page, clone of Boards menu)
    Route::post('/misintern/tasks', [\App\Http\Controllers\MisinternController::class, 'storeTask'])->name('misintern.tasks.store');
    Route::put('/misintern/tasks/{taskId}', [\App\Http\Controllers\MisinternController::class, 'updateTask'])->name('misintern.tasks.update');
    Route::delete('/misintern/tasks/{taskId}', [\App\Http\Controllers\MisinternController::class, 'deleteTask'])->name('misintern.tasks.delete');
    Route::get('/misintern/lists/{boardId}', [\App\Http\Controllers\MisinternController::class, 'getListsByBoard'])->name('misintern.lists');
    Route::get('/misintern/cards/{listId}', [\App\Http\Controllers\MisinternController::class, 'getCardsByList'])->name('misintern.cards');
    Route::get('/api/misintern/cards/{cardId}', [\App\Http\Controllers\MisinternController::class, 'getCard'])->name('misintern.card.get');
    Route::get('/misintern/cards/{cardId}/tasks', [\App\Http\Controllers\MisinternController::class, 'getInternTasks'])->name('misintern.card.tasks');
    Route::post('/misintern/board-member', [\App\Http\Controllers\MisinternController::class, 'manageBoardMember'])->name('misintern.board-member');
    Route::get('/misintern/board-members', [\App\Http\Controllers\MisinternController::class, 'getBoardMembersWithPagination'])->name('misintern.board-members');
    Route::post('/misintern/archive/{boardId}', [\App\Http\Controllers\MisinternController::class, 'archiveBoard'])->name('misintern.archive');

    // Intern Task Management Routes (MIS Feature - from card modal, keep for backward compatibility)
    Route::get('/cards/{cardId}/intern-tasks', [BoardsController::class, 'getInternTasks'])->name('cards.intern-tasks.get');
    Route::post('/intern-tasks', [BoardsController::class, 'storeInternTask'])->name('intern-tasks.store');
    Route::put('/intern-tasks/{taskId}', [BoardsController::class, 'updateInternTask'])->name('intern-tasks.update');
    Route::delete('/intern-tasks/{taskId}', [BoardsController::class, 'deleteInternTask'])->name('intern-tasks.delete');

    Route::get('/{page}', [PageController::class, 'index'])->name(''); // route list
    Route::post('/{page}', [PageController::class, 'index'])->name(''); // route store
    Route::get('/{page}/{action}', [PageController::class, 'index'])->name(''); // route show, add, edit
    Route::put('/{page}/{action}', [PageController::class, 'index'])->name(''); // route update
    Route::delete('/{page}/{action}', [PageController::class, 'index'])->name(''); // route delete(destroy)
    Route::get('/{page}/{action}/{id}', [PageController::class, 'index'])->name(''); // route CRUD

});
