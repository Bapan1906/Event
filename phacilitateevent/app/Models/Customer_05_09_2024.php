<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'id',
        'reg_id',
        'full_name',
        'phone_no',
        'email',
        'document_type',
        'document_id',
        'document_url',
        'address',
        'status',
        'gurdian_name',
        'gurdian_type',
        'occupation',
        'by_faith',
        'nationality',
        'dob',
        'category_id',
        'qr_id'
    ];
}
