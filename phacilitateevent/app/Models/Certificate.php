<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    

    protected $table = 'certificates';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'event_id',
        'name',
        'title',
        'signature_name',
        'signature_position',
        'body_header',
        'body',
        'address',
        
    ];

   
}
