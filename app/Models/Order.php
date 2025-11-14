<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'user_id',
        'name',
        'phone',
        'email',
        'event_date',
        'details',
        'images',
        'price',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
        'price' => 'decimal:2',
        'images' => 'array',
    ];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function invitation()
    {
        return $this->hasOne(Invitation::class);
    }
}
