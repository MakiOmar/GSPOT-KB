<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KbSynonym extends Model
{
    protected $table = 'kb_synonyms';

    protected $fillable = [
        'term',
        'aliases',
    ];

    protected function casts(): array
    {
        return [
            'aliases' => 'array',
        ];
    }
}
