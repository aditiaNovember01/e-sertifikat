<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    protected $fillable = [
        'user_id', 'name', 'background_path',
        'text_elements', 'is_public', 'cloned_from',
    ];

    protected function casts(): array
    {
        return [
            'text_elements' => 'array',
            'is_public'     => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(GenerationJob::class);
    }
}
