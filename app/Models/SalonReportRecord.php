<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonReportRecord extends Model
{
    protected $table = 'b0695_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'owner_name', 'location_name', 'quantity_count'];

    protected $casts = ['retail_added' => 'boolean'];
}
