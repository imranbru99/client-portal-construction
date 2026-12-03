<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalConstructionCrew extends Model
{
    protected $table = 'b0280_crew';

    protected $fillable = ['phone_no', 'skill_name', 'review_on', 'badge_code', 'shift_name', 'hourly_rate'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
