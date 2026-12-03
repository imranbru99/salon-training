<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonTrainingCash extends Model
{
    protected $table = 'b0724_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'paid_amount', 'method_name', 'money_state', 'receipt_sent'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
