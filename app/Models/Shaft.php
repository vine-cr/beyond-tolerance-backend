<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shaft extends Model
{
    protected $fillable = [
        'nominal',
        'letter',
        'it'
    ];
}
