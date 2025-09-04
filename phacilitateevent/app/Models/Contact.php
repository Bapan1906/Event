<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\UsesUuid;

class Contact extends Model
{
    use UsesUuid;
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'message',
    ];
}
