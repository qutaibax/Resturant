<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = [
        'name',
        'type_id',
        'city_name',
        'location',
        'phone_number',
        'initial_rating',
        'open_time',
        'close_time',
        'description',
    ];

    public function type()
    {
        return $this->belongsTo(Type::class);
    }
}
