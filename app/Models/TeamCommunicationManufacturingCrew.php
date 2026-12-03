<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationManufacturingCrew extends Model
{
    protected $table = 'b0198_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'hired_on', 'skill_name', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date'];
}
