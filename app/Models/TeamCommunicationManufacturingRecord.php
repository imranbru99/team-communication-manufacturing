<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationManufacturingRecord extends Model
{
    protected $table = 'b0198_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'reference_code', 'condition_note', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
