<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonTrainingParty extends Model
{
    protected $table = 'b0724_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'handler_name', 'tax_amount', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
