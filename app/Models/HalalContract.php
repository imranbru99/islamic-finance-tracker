<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HalalContract extends Model
{
    protected $table = 'halal_contracts';

    protected $fillable = ['contract_name', 'signed_on', 'profit', 'riba_refused', 'contract_type', 'scholar', 'terms'];

    protected $casts = ['signed_on' => 'date', 'profit' => 'decimal:2', 'riba_refused' => 'boolean'];
}
