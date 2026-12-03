<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalExpenseRecord extends Model
{
    protected $table = 'b0676_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'reference_code', 'approved_flag', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'approved_flag' => 'boolean'];
}
