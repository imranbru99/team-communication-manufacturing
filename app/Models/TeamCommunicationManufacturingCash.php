<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationManufacturingCash extends Model
{
    protected $table = 'b0198_cash';

    protected $fillable = ['payer_name', 'issued_on', 'method_name', 'money_state', 'late_fee', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'late_fee' => 'decimal:2'];
}
