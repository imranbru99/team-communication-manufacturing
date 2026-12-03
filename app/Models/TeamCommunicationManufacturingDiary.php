<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationManufacturingDiary extends Model
{
    protected $table = 'b0198_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'severity', 'attachment_ref', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
