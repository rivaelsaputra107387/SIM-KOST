<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLES = [
        'Admin' => 'Admin',           // Pengelola utama sistem
        'User' => 'User',            // User Kontrakan
    ];


    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }

    /**
     * Get profile picture URL with fallback
     */
    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile && $this->profile->profile_picture) {
            return asset('storage/' . $this->profile->profile_picture);
        }

        return asset('dashboard/img/faces/face1.jpg'); // default image
    }

    /**
     * Get profile picture path
     */
    public function getProfilePicturePath()
    {
        return $this->profile?->profile_picture;
    }

    /**
     * Check if user has profile picture
     */
    public function hasProfilePicture()
    {
        return $this->profile && $this->profile->profile_picture;
    }

    // Relasi dengan profile
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    // Relasi dengan bookings (reservasi)
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi dengan reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Relasi dengan properties (kontrakan yang dibuat admin)
    public function properties()
    {
        return $this->hasMany(Property::class, 'created_by');
    }

    // Relasi dengan notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Relasi dengan verified payments
    public function verifiedPayments()
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }
}
