<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageForecastingDiary extends Model
{
    protected $table = 'b0770_diary';

    protected $fillable = ['location_name', 'entry_body', 'severity', 'cost_impact', 'next_step', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
