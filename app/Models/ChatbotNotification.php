<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'phone_number',
        'message_type',
        'message',
        'status',
        'wablas_response',
        'sent_at',
        'retry_count',
        'scheduled_at',
    ];

    protected $casts = [
        'wablas_response' => 'array',
        'sent_at' => 'datetime',
        'scheduled_at' => 'datetime',
    ];

    public const MESSAGE_TYPES = [
        'booking_reminder' => 'Booking Reminder',
        'payment_due' => 'Payment Due',
        'booking_expired' => 'Booking Expired',
        'booking_confirmed' => 'Booking Confirmed',
    ];

    // Relasi dengan booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Helper method untuk mark as sent
    public function markAsSent($response = null)
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
            'wablas_response' => $response,
        ]);
    }

    // Helper method untuk mark as failed
    public function markAsFailed($response = null)
    {
        $this->update([
            'status' => 'failed',
            'retry_count' => $this->retry_count + 1,
            'wablas_response' => $response,
        ]);
    }
}