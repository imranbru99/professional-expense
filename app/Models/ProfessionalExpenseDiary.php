<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalExpenseDiary extends Model
{
    protected $table = 'b0676_diary';

    protected $fillable = ['owner_name', 'entry_body', 'witness_name', 'next_step', 'diary_note', 'happened_on'];

    protected $casts = ['happened_on' => 'date'];
}
