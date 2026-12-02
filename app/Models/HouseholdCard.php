<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseholdCard extends Model
{
    protected $table = 'household_cards';

    protected $fillable = ['household', 'ministry', 'joined_on', 'printable', 'adults', 'status', 'pastoral'];

    protected $casts = ['joined_on' => 'date', 'printable' => 'boolean'];
}
