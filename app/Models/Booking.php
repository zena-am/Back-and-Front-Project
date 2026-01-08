<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    protected $fillable = [
        'apartment_id',
        'tenant_id',
        'start_date',
        'end_date',
        'total_price',
        'status'
    ];
    protected $guarded = ['id'];
    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'total_price' => 'decimal:2',
        'old_data' => 'array',

    ];




    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
    public function review()
    {
        return $this->hasOne(Review::class, 'booking_id');
    }
    public function invoices()
    {
        return $this->hasOne(Invoice::class, 'booking_id');
    }
}
