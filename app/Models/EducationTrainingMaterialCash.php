<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationTrainingMaterialCash extends Model
{
    protected $table = 'b0399_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'currency_code', 'due_on', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'due_on' => 'date'];
}
