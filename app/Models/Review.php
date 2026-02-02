<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_id',
        'booking_id',
        'rating',
        'review_text',
        'is_published',
    ];

    // Relasi dengan user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan property
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    // Relasi dengan booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
