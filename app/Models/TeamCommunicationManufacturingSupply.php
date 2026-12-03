<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationManufacturingSupply extends Model
{
    protected $table = 'b0198_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'quality_ok', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
