<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonReportParty extends Model
{
    protected $table = 'b0695_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'due_on', 'location_name', 'renewal_on'];

    protected $casts = ['opened_on' => 'date', 'due_on' => 'date', 'renewal_on' => 'date'];
}
