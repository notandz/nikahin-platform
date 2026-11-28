<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer_id',
        'slug',
        'title',
        'design_data',
        'meta_data',
        'published_html',
        'published_css',
        'published_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'meta_data' => 'array',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(InvitationVersion::class)->orderByDesc('version_number');
    }

    public function media(): HasMany
    {
        return $this->hasMany(InvitationMedia::class)->latest();
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class)->latest();
    }

    /**
     * Simpan snapshot versi baru untuk riwayat revisi dan rollback.
     */
    public function saveNewVersion(string $designData, User $creator, ?string $summary = null): InvitationVersion
    {
        $latestVersionNumber = $this->versions()->max('version_number') ?? 0;
        $nextVersion = $latestVersionNumber + 1;

        $version = $this->versions()->create([
            'version_number' => $nextVersion,
            'design_data' => $designData,
            'created_by' => $creator->id,
            'change_summary' => $summary ?: ('Versi ' . $nextVersion),
            'created_at' => now(),
        ]);

        $this->update([
            'design_data' => $designData,
        ]);

        return $version;
    }

    /**
     * Cek apakah undangan sudah kedaluwarsa.
     */
    public function isExpired(): bool
    {
        return $this->expires_at !== null && now()->greaterThanOrEqualTo($this->expires_at);
    }
}
