<?php

use App\Http\Controllers\Api\AccessController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\Api\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/laravel-version', function (Request $request) {
    $validToken = env('APPVERSION'); // Replace with your secure token

    if ($request->query('token') !== $validToken) {
        abort(403, 'Unauthorized access');
    }
    return response()->json([
        'laravel_version' => App::version(),
    ]);
});

// Panggil controller untuk ringkasan akses hari ini
Route::get('/today-access-summary', [AccessController::class, 'todayAccessSummary']);

// API endpoint untuk mendapatkan jumlah unread notifications
Route::get('/unread-notifications-count', [NotificationsController::class, 'getUnreadCount']);
Route::get('/notifications/unread-count', [NotificationsController::class, 'getUnreadCount']);

// API endpoint untuk mendapatkan users dengan pagination dan search (untuk board member management)
Route::middleware('web')->get('/users', [\App\Http\Controllers\BoardsController::class, 'getUsers']);

// Search API endpoints
Route::middleware('web')->group(function () {
    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/search/suggestions', [SearchController::class, 'suggestions']);
    
    // Notification preferences endpoints
    Route::get('/user/notification-preferences', [NotificationsController::class, 'getNotificationPreferences']);
    Route::post('/user/notification-preferences', [NotificationsController::class, 'updateNotificationPreferences']);
});

// Test search endpoint without session requirement
Route::get('/search-test', function(Request $request) {
    $query = $request->get('q', 'Board');
    
    try {
        $boards = DB::table('boards')
            ->join('board_user', 'boards.id', '=', 'board_user.board_id')
            ->where('board_user.user_id', 1)
            ->where('board_user.isactive', '1')
            ->where('boards.title', 'LIKE', "%{$query}%")
            ->where('boards.isactive', '1')
            ->select('boards.id', 'boards.title')
            ->limit(5)
            ->get();
            
        return response()->json([
            'status' => 'success',
            'query' => $query,
            'boards' => $boards,
            'count' => $boards->count()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
