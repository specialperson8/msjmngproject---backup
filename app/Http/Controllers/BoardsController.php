<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;
use Illuminate\Support\Facades\Auth;

class BoardsController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index($data)
  {
    $user = Auth::user();
    $userId = $user->id; // Use the actual id column, not the primary key (username)
    
    // Get recently viewed boards (last 5 boards ordered by updated_at)
    $data['recently_viewed'] = Board::recentlyViewed($userId, 5)->get();
    
    // Get my boards (boards where user is admin/creator)
    $data['my_boards'] = Board::active()
      ->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
              ->where('board_user.isactive', '1')
              ->where('role_in_board', 'admin');
      })
      ->orderBy('created_at', 'desc')
      ->get();
    
    // Get shared boards (boards where user is member or viewer, not admin)
    $data['shared_boards'] = Board::active()
      ->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
              ->where('board_user.isactive', '1')
              ->whereIn('role_in_board', ['member', 'viewer']);
      })
      ->orderBy('created_at', 'desc')
      ->get();
    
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
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   */
  public function show($data)
  {
    $user = Auth::user();
    $userId = $user->id;
    
    // Get the board ID from the data array
    $id = $data['idencrypt'];
    
    // Find the board and ensure user has access
    $data['board'] = Board::active()
      ->whereHas('users', function ($query) use ($userId) {
        $query->where('user_id', $userId)
              ->where('board_user.isactive', '1');
      })
      ->findOrFail($id);
    
    // Update the board's updated_at timestamp to track "recently viewed"
    $data['board']->touch();
    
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
  public function update(Request $request, string $id)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }
}
