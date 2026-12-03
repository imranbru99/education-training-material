<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationTrainingMaterialParty extends Model
{
    protected $table = 'b0399_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'learner_note', 'since_on', 'money_amount'];

    protected $casts = ['since_on' => 'date', 'money_amount' => 'decimal:2'];
}
