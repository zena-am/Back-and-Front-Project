<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApartmentAvailability extends Model
{
    protected $fillable = [
        'apartment_id',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
    ];

    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }
}

