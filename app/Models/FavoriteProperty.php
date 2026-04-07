<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteProperty extends Model
{
    protected $table = 'favorite_properties';
    protected $fillable = ['user_id', 'property_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}