<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    protected $table = 'logs';
}
