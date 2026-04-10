<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Productivity extends Model
{
    protected $fillable = [
        'product_line',
        'produced',
        'defects',
        'production_date',
    ];
}
