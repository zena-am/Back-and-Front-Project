<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{
    protected $fillable = [
        'owner_id',
        'governorate',
        'city',
        'area',
        'image',
        'monthly_rent',
        'available_from',
        'available_to',
        'status'
    ];
    protected $guarded = ['id'];
    protected $casts = [
        'available_from' => 'datetime:Y-m-d',
        'available_to' => 'datetime:Y-m-d',
        'monthly_rent' => 'decimal:2',
    ];


    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    public function reviews()
    {
        return $this->hasMany(Review::class, 'apartment_id');
    }
}
