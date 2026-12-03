<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonTrainingSupply extends Model
{
    protected $table = 'b0724_supply';

    protected $fillable = ['item_name', 'next_delivery', 'preferred', 'warehouse_name', 'tax_number', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
