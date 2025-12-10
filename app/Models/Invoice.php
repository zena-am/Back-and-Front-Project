<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'booking_id',
        'tatal_price',
        'notes'
    ];
    protected $guarded = ['id'];
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
