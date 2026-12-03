<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalConstructionRecord extends Model
{
    protected $table = 'b0280_record';

    protected $fillable = ['job_code', 'site_name', 'cost_to_date', 'safe_to_work', 'tax_amount', 'sequence_no'];

    protected $casts = ['cost_to_date' => 'decimal:2', 'safe_to_work' => 'boolean', 'tax_amount' => 'decimal:2'];
}
