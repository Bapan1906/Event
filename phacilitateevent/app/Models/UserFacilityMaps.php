<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFacilityMaps extends Model
{
    use HasFactory;

    protected $table = 'user_to_facility_maps';
    protected $primaryKey = 'id';

    protected $fillable = [
        
        'event_id',
        'facility_id',
        'user_id'
        
    ];
}