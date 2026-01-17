<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_type',
        'name',
        'email',
        'phone',
        'country',
        'eventname',
        'eventcity',
        'boothsize',
        'budget',
        'cmpnyname',
        'call_time',
        'information',
        'pageurl',
        'ipadd',
        'full_number',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

