<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageForecastingParty extends Model
{
    protected $table = 'b0770_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'channel_name', 'balance_due', 'source_name'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
