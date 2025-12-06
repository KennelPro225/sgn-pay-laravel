<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppApiKey extends Model
{
    protected $hidden = ['api_key'];

    protected $fillable = [
        'application_id',
        'api_key',
        'status',
    ];
}
