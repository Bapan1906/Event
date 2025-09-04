<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; //  Required for Auth
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;

    protected $table = 'customers';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'reg_id',
        'event_id',
        'full_name',
        'institute',
        'state',
        'member',
        'phone_no',
        'email',
        'accompany',
        'accompany_name',
        'address',
        'password',
        'status',
        'amount',
        'pay_mode',
        'ref_no',
        'category_id',
        'qr_id'
    ];

    // If your 'customers' table stores passwords in hashed form
    protected $hidden = [
        'password',
    ];
}
