<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'package_id',
        'departure_date',
        'participants_count',
        'leader_name',
        'identity_number',
        'addons',
        'notes',
        'total_price',
        'payment_method',
        'sender_name',
        'payment_proof',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'addons' => 'array',
            'departure_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}