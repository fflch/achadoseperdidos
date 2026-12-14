<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ItemStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Throwable;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'description',
        'image_path',
        'status',
        'found_at',
        'delivered_to',
        'receiver_doc',
        'delivered_at',
        'user_id',
        'atualizado_por',
    ];

    protected $casts = [
        'status' => ItemStatus::class,
        'found_at' => 'date',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'disponivel',
    ];

    protected $hidden = [
        'receiver_doc',
    ];

    protected function receiverDoc(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): ?string {
                if ($value === null || $value === '') {
                    return $value;
                }

                try {
                    return Crypt::decryptString($value);
                } catch (Throwable) {
                    return $value;
                }
            },
            set: fn (?string $value) => ($value === null || $value === '')
                ? null
                : Crypt::encryptString($value),
        );
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    public function atualizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'atualizado_por');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', ItemStatus::Available);
    }

    public function scopeDelivered(Builder $query): Builder
    {
        return $query->where('status', ItemStatus::Delivered);
    }

    public function estaDisponivel(): bool
    {
        return $this->status === ItemStatus::Available;
    }
}
