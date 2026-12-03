<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationTrainingMaterialRecord extends Model
{
    protected $table = 'b0399_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'owner_name', 'handler_name', 'tax_amount'];

    protected $casts = ['session_on' => 'date', 'tax_amount' => 'decimal:2'];
}
