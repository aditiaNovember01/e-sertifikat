<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GenerationJob extends Model
{
    protected $fillable = [
        'user_id', 'template_id', 'template_name', 'type',
        'status', 'total_count', 'success_count', 'failed_count',
        'output_folder', 'output_zip', 'failed_names',
    ];

    protected function casts(): array
    {
        return [
            'failed_names' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'Menunggu',
            'processing' => 'Diproses',
            'done'       => 'Selesai',
            'partial'    => 'Sebagian',
            'failed'     => 'Gagal',
            default      => $this->status,
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'bulk' ? 'Bulk CSV' : 'Single';
    }
}
