<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageForecastingCash extends Model
{
    protected $table = 'b0770_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'issued_on', 'due_on', 'paid_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
