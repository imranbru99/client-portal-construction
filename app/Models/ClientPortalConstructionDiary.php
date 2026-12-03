<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalConstructionDiary extends Model
{
    protected $table = 'b0280_diary';

    protected $fillable = ['owner_name', 'entry_body', 'witness_name', 'attachment_ref', 'next_step', 'happened_at'];

    protected $casts = ['happened_at' => 'datetime'];
}
