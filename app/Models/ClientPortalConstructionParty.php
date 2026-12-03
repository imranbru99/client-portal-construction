<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalConstructionParty extends Model
{
    protected $table = 'b0280_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'account_note', 'location_name', 'renewal_on'];

    protected $casts = ['open_balance' => 'decimal:2', 'renewal_on' => 'date'];
}
