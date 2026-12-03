<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalExpenseSupply extends Model
{
    protected $table = 'b0676_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
