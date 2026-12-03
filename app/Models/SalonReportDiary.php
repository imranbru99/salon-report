<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonReportDiary extends Model
{
    protected $table = 'b0695_diary';

    protected $fillable = ['location_name', 'entry_body', 'witness_name', 'minutes_spent', 'next_step', 'happened_on'];

    protected $casts = ['happened_on' => 'date'];
}
