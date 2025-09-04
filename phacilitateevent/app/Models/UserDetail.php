<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\UsesUuid;

class UserDetail extends Model
{
    use UsesUuid;
    use HasFactory;

    protected $fillable = [
        'document_url',
        'user_key',
         'name',
         'email',
         'phone_number',
         'address',
         'status'

    ];
}
