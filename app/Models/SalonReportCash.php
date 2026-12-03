<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonReportCash extends Model
{
    protected $table = 'b0695_cash';

    protected $fillable = ['payer_name', 'due_on', 'paid_amount', 'reference_code', 'chase_on', 'receipt_sent'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
