<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonTrainingRecord extends Model
{
    protected $table = 'b0724_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'channel_name', 'handler_name', 'external_ref'];

    protected $casts = ['retail_added' => 'boolean'];
}
