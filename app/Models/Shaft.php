<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shaft extends Model
{
    protected $fillable = [
        'itNumber',
        'nominal',
        'fundamentalDeviation',
        'upperDeviation',
        'lowerDeviation'
    ];

    protected $casts = [
        'itNumber'             => 'integer',
        'nominal'              => 'integer',
        'fundamentalDeviation' => 'decimal, 2',
        'upperDeviation'       => 'decimal, 2',
        'lowerDeviation'       => 'decimal, 2'
    ];
}
