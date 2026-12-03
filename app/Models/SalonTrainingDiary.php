<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonTrainingDiary extends Model
{
    protected $table = 'b0724_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'public_flag', 'diary_note', 'happened_on', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
