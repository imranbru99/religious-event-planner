<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HolyEvent extends Model
{
    protected $table = 'holy_events';

    protected $fillable = ['event_name', 'tradition', 'meets_on', 'hall_name', 'guests_invited', 'expected', 'plan'];

    protected $casts = ['meets_on' => 'datetime', 'guests_invited' => 'boolean'];
}
