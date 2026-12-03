<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalExpenseCrew extends Model
{
    protected $table = 'b0676_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'skill_name', 'crew_note', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
