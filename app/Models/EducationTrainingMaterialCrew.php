<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationTrainingMaterialCrew extends Model
{
    protected $table = 'b0399_crew';

    protected $fillable = ['phone_no', 'hired_on', 'hours_week', 'overtime_ok', 'badge_code', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
