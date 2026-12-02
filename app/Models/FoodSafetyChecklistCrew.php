<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodSafetyChecklistCrew extends Model
{
    protected $table = 'b0115_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hours_week', 'active_crew', 'station_name', 'skill_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
