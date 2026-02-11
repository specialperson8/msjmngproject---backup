<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternTask extends Model
{
    use HasFactory;

    protected $table = 'intern_tasks';

    protected $fillable = [
        'board_id',
        'list_id',
        'card_id',
        'website',
        'uraian',
        'deadline',
        'status',
        'catatan',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    // Relasi ke Board
    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    // Relasi ke List (Mentor)
    public function list()
    {
        return $this->belongsTo(BoardList::class, 'list_id');
    }

    // Relasi ke Card (Intern)
    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}
