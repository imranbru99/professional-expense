<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalExpenseCash extends Model
{
    protected $table = 'b0676_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'tax_amount', 'method_name', 'chase_on'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
