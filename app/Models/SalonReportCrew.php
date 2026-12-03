<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonReportCrew extends Model
{
    protected $table = 'b0695_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'skill_name', 'review_on', 'badge_code', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
