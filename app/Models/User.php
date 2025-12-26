<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */


    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }


    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'profile_image',
        'national_id_image',
        'birth_date',
        'status'


    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'datetime:Y-m-d',
            'password' => 'hashed',
        ];
    }
    public function roles()
    {
        return $this->hasMany(Role::class, 'user_id');
    }
    public function apartments()
    {
        return $this->hasMany(Apartment::class, 'owner_id');
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'tenant_id');
    }
    public function reviews()
    {
        return $this->hasMany(Review::class, 'tenant_id');
    }


}
