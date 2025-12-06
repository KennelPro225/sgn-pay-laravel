<?php

namespace App\Models;

use App\Enums\DefaultStatusEnum;
use Illuminate\Database\Eloquent\Model;

class DocumentUser extends Model
{
    protected $fillable = [
        'user_id',
        'document_id',
        'document_path_recto',
        'document_path_verso',
        'status',
    ];

    protected $hidden = [
        'document_path_recto',
        'document_path_verso',
    ];

    protected function casts(): array
    {
        return [
            'status' => DefaultStatusEnum::class,
        ];
    }
}
