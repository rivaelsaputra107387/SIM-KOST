<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyAmenity extends Model
{
    use HasFactory;

    protected $table = 'property_amenities';
    

    protected $fillable = [
        'property_id',
        'amenity_id',
    ];

    // Relasi dengan property
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    // Relasi dengan amenity
    public function amenity()
    {
        return $this->belongsTo(Amenity::class);
    }
}
