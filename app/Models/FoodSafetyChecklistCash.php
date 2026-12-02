<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodSafetyChecklistCash extends Model
{
    protected $table = 'b0115_cash';

    protected $fillable = ['money_title', 'due_on', 'chase_on', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
