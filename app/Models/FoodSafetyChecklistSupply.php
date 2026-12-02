<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodSafetyChecklistSupply extends Model
{
    protected $table = 'b0115_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'preferred', 'quality_ok', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
