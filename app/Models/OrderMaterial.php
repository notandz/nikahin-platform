<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'event_type',
        'bride_name',
        'groom_name',
        'event_dates',
        'locations',
        'custom_text',
        'music_preference',
        'is_complete',
    ];

    protected function casts(): array
    {
        return [
            'event_dates' => 'array',
            'locations' => 'array',
            'is_complete' => 'boolean',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
