<?php

namespace App\Models;

use App\Concerns\UsesUuid;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class StaticPage extends Model
{
    use UsesUuid;

    protected $table = "static_page";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'slug',
        'section',
        'content'
    ];
}
