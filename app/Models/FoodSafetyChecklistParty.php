<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodSafetyChecklistParty extends Model
{
    protected $table = 'b0115_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'priority_band', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
