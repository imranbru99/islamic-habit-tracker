<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmalCheck extends Model
{
    protected $table = 'amal_checks';

    protected $fillable = ['amal_name', 'checked_on', 'kept', 'streak', 'broke', 'category', 'note'];

    protected $casts = ['checked_on' => 'date', 'kept' => 'boolean', 'broke' => 'boolean'];
}
