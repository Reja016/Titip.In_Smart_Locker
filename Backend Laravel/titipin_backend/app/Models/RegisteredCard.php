<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegisteredCard extends Model
{
    protected $fillable = [
        'rfid_uid',
        'owner_name',
        'email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi: Kartu ini memiliki banyak sesi loker
     */
    public function lockerSessions()
    {
        return $this->hasMany(LockerSession::class, 'rfid_uid', 'rfid_uid');
    }
}
