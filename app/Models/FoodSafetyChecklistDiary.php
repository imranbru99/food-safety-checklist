<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodSafetyChecklistDiary extends Model
{
    protected $table = 'b0115_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'closed_flag', 'witness_name', 'attachment_ref', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
