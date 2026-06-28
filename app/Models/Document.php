<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Document extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'uuid',
        'title',
        'content',
        'created_by',
        'is_starred',
        'is_trashed',
        'last_opened_at',
    ];

    /**
     * Cast tipe data.
     */
    protected $casts = [
        'is_starred'     => 'boolean',
        'is_trashed'     => 'boolean',
        'last_opened_at' => 'datetime',
    ];

    // =========================================================
    // Boot — generate UUID otomatis saat create
    // =========================================================

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Document $document) {
            if (empty($document->uuid)) {
                $document->uuid = (string) Str::uuid();
            }
        });
    }

    // =========================================================
    // Route model binding — gunakan UUID bukan ID
    // =========================================================

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    // =========================================================
    // Relationships
    // =========================================================

    /**
     * Dokumen dimiliki oleh satu user.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // =========================================================
    // Scopes
    // =========================================================

    /**
     * Hanya dokumen yang tidak di-trash.
     */
    public function scopeActive($query)
    {
        return $query->where('is_trashed', false);
    }

    /**
     * Dokumen milik user tertentu.
     */
    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('created_by', $userId);
    }
}
