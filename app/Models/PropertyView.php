<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyView extends Model
{
    protected $fillable = [
        'property_id',
        'ip_address',
        'user_agent'
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}