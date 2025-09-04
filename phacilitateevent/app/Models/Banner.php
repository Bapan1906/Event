<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\UsesUuid;

class Banner extends Model
{
    use UsesUuid;
    use HasFactory;

    protected $fillable = [
        'title',
        'banner_image',
        'status',
        'button_link'
    ];
}
