<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonTrainingCrew extends Model
{
    protected $table = 'b0724_crew';

    protected $fillable = ['role_title', 'hired_on', 'active_crew', 'overtime_ok', 'crew_note', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
