<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'property_id',
        'start_date',
        'end_date',
        'duration_months',
        'total_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Scope untuk booking yang sudah expired
     */
    public function scopeExpired($query)
    {
        return $query->where('end_date', '<', Carbon::now()->format('Y-m-d'))
            ->whereIn('status', ['confirmed', 'pending']);
    }

    /**
     * Check apakah booking sudah expired
     */
    public function isExpired()
    {
        return $this->end_date < Carbon::now()->format('Y-m-d');
    }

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

    // Relasi dengan payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Relasi dengan review
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    // Relasi dengan invoice
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    // Helper method untuk menghitung total harga
    public function calculateTotalPrice()
    {
        return $this->property->monthly_price * $this->duration_months;
    }

    // Di Booking.php
    public function chatbotNotifications()
    {
        return $this->hasMany(ChatbotNotification::class);
    }


    // di App\Models\Booking.php
    public function scopeConfirmedOrPending($query)
    {
        return $query->whereIn('status', ['confirmed', 'pending']);
    }
}
