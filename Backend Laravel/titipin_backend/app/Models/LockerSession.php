<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LockerSession extends Model
{
    protected $fillable = [
        'rfid_uid',
        'owner_name',
        'email',
        'locker_id',
        'is_locked',
        'has_items',
        'weight',
        'email_notified',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'has_items' => 'boolean',
        'weight' => 'float',
    ];

    /**
     * Relasi: Sesi ini dimiliki oleh kartu terdaftar
     */
    public function registeredCard()
    {
        return $this->belongsTo(RegisteredCard::class, 'rfid_uid', 'rfid_uid');
    }
}
