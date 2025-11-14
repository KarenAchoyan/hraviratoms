<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'template_id',
        'guest_of',
        'name',
        'attending',
        'guest_count',
        'message',
        'phone',
        'email',
    ];

    protected $casts = [
        'attending' => 'boolean',
        'guest_count' => 'integer',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function template()
    {
        return $this->belongsTo(\App\Models\Template::class);
    }
}
