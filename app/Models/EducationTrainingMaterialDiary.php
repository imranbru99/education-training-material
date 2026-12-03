<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationTrainingMaterialDiary extends Model
{
    protected $table = 'b0399_diary';

    protected $fillable = ['location_name', 'entry_body', 'severity', 'witness_name', 'attachment_ref', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
