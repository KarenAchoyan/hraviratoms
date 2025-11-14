<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'unique_code',
        'custom_url',
        'title',
        'message',
        'data',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'data' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invitation) {
            if (empty($invitation->unique_code)) {
                $invitation->unique_code = Str::random(16);
            }
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function rsvps()
    {
        return $this->hasMany(Rsvp::class);
    }

    public function attendingRsvps()
    {
        return $this->hasMany(Rsvp::class)->where('attending', true);
    }

    public function notAttendingRsvps()
    {
        return $this->hasMany(Rsvp::class)->where('attending', false);
    }
}
