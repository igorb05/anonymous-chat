<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'room_code',
        'session_id',
        'username',
        'joined_at',
        'last_seen_at'
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    // $participant->touch('last_seen_at');
    public function updateLastSeen()
    {
        $this->last_seen_at = $this->freshTimestamp();
        return $this->save();
    }
}
