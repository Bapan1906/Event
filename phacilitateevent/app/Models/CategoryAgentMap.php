<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryAgentMap extends Model
{
    protected $fillable = [
        'id',
        'commission_category_id', 
        'user_id'
        
    ];

    public function commissionCategory()
    {
        return $this->belongsTo(CommissionCategory::class);
    }
}
