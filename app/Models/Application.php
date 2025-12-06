<?php

namespace App\Models;

use App\Enums\DefaultStatusEnum;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'app_name',
        'app_description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => DefaultStatusEnum::class,
        ];
    }
}
