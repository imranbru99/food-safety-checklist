<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodSafetyChecklistRecord extends Model
{
    protected $table = 'b0115_record';

    protected $fillable = ['checklist_name', 'site_name', 'checked_at', 'hazard_note', 'fired_at', 'handler_name'];

    protected $casts = ['checked_at' => 'datetime', 'fired_at' => 'datetime'];
}
