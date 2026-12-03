<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalConstructionCash extends Model
{
    protected $table = 'b0280_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'issued_on', 'due_on', 'net_amount', 'tax_amount'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
