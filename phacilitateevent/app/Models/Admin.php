<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Concerns\UsesUuid;

class Admin extends Authenticatable
{
    use UsesUuid;
    protected $guard = 'admin';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'email',
        'password',
        'profile_photo',
        'name',
        'phone',
        'password_reset_token',
        'token_expire_time',
        'company_name',
        'address',
        'postal_code',
        'country_code',
        'website',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password'
    ];

    // protected $casts = [
    //     "id" => "uuid"
    // ];

}
