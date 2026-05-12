<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'client_name',
        'email',
        'phone',
        'event_type',
        'other_specification',
        'venue',
        'event_date',
        'event_time',
        'guest_count',
        'special_requests',
        'status',
    ];

    public function review() {
        return $this->hasOne(Review::class);
    }
}