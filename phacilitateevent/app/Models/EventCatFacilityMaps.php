<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCatFacilityMaps extends Model
{
    use HasFactory;

    protected $table = 'event_cat_facility_maps';
    protected $primaryKey = 'id';

    protected $fillable = [
        'event_id',
        'category_id',
        'facility_id',
        
    ];
}