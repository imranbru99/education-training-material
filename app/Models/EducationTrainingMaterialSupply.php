<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationTrainingMaterialSupply extends Model
{
    protected $table = 'b0399_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'currency_code', 'last_cost', 'lead_days', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
