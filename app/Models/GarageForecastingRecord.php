<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageForecastingRecord extends Model
{
    protected $table = 'b0770_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'window_end', 'source_name', 'sequence_no'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
