<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'apartment_id',
        'tenant_id',
        'booking_id',
        'rating',
        'comment',
        'status',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'rating' => 'integer',
    ];


    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }


    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }


    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
