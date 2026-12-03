<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationManufacturingParty extends Model
{
    protected $table = 'b0198_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'owner_name', 'tax_amount', 'balance_due'];

    protected $casts = ['tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
