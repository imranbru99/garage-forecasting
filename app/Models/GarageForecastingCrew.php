<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageForecastingCrew extends Model
{
    protected $table = 'b0770_crew';

    protected $fillable = ['station_name', 'overtime_ok', 'crew_note', 'emergency_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
