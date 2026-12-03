<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalConstructionSupply extends Model
{
    protected $table = 'b0280_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'lead_days', 'min_order', 'supply_note', 'tax_number'];

    protected $casts = [];
}
