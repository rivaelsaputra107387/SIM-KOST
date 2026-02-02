<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public const PAYMENT_TYPES = [
        'monthly_rent' => 'Monthly Rent',
    ];
    public const PAYMENT_METHOD = [
        'cash',
        'bank_transfer',
    ];

    // Status untuk Midtrans
    public const MIDTRANS_STATUS = [
        'pending' => 'Pending',
        'paid' => 'Paid',
        'expired' => 'Expired',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
    ];

    protected $fillable = [
        'booking_id',
        'payment_account_id',
        'payment_code',

        // Kolom Midtrans
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_transaction_status',
        'midtrans_payment_type',
        'midtrans_response',

        'amount',
        'payment_method',
        'bank_name',
        'account_number',
        'account_name',
        'proof_of_payment',
        'status',
        'payment_type',
        'payment_date',
        'notes',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'payment_date' => 'date',
        'midtrans_response' => 'array', // Cast JSON ke array
    ];

    // Relasi dengan booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Relasi dengan admin verifikator
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Relasi dengan rekening tujuan
    public function paymentAccount()
    {
        return $this->belongsTo(PaymentAccount::class);
    }

    // Helper method untuk check apakah menggunakan Midtrans
    public function isMidtransPayment()
    {
        return !empty($this->midtrans_order_id);
    }

    // Helper method untuk mendapatkan status yang user-friendly
    public function getStatusLabel()
    {
        return self::MIDTRANS_STATUS[$this->status] ?? ucfirst($this->status);
    }

    // di App\Models\Payment.php
    public function scopeVerifiedOrPaid($query)
    {
        return $query->whereIn('status', ['verified', 'paid']);
    }
}
