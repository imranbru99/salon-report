<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonReportSupply extends Model
{
    protected $table = 'b0695_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
