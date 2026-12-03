<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalExpenseParty extends Model
{
    protected $table = 'b0676_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'quantity_count', 'money_amount', 'window_end'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
