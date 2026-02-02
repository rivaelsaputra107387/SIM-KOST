<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'address',
        'city',
        'province',
        'postal_code',
        'type',
        'size',
        'bedrooms',
        'bathrooms',
        'class_type',
        'is_furnished',
        'has_ac',
        'has_water_heater',
        'has_wifi',
        'has_parking',
        'monthly_price',
        'daily_price', // TAMBAH INI
        'status',
        'available_from',
        'created_by',
    ];

    // Relasi dengan user (admin yang membuat)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi dengan images
    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    // Relasi dengan amenities
    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'property_amenities');
    }

    // Relasi dengan bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi dengan reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Get primary image
    public function getPrimaryImage()
    {
        return $this->images()->where('is_primary', true)->first();
    }

    // TAMBAH METHOD INI untuk auto-calculate monthly price
    public function getDisplayMonthlyPriceAttribute()
    {
        return $this->daily_price * 30;
    }

    // TAMBAH METHOD INI untuk calculate total berdasarkan hari actual
    public function calculateTotalPrice($startDate, $endDate)
    {
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        $days = $start->diffInDays($end);

        return $this->daily_price * $days;
    }
}
