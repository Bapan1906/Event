<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\UsesUuid;

class PageManagement extends Model
{
    use UsesUuid;
    use HasFactory;

    protected $fillable = [
        'page_title',
        'slug',
        'short_description',
        'long_description',
        'banner_image',
        'meta_title',
        'meta_description',
        'meta_keyword',
        'status'
    ];
}
