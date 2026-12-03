<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageForecastingSupply extends Model
{
    protected $table = 'b0770_supply';

    protected $fillable = ['sku_code', 'last_cost', 'lead_days', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
