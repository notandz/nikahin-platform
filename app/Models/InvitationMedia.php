<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class InvitationMedia extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'invitation_id',
        'file_type',
        'original_name',
        'storage_disk',
        'file_path',
        'file_size_bytes',
        'mime_type',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size_bytes' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    /**
     * URL publik untuk file media (root-relative untuk disk public agar kompatibel di semua port/host).
     */
    public function getUrlAttribute(): string
    {
        if ($this->storage_disk === 'public') {
            return '/storage/' . ltrim($this->file_path, '/');
        }

        return Storage::disk($this->storage_disk)->url($this->file_path);
    }
}
