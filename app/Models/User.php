<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;
use Uspdev\SenhaunicaSocialite\Traits\HasSenhaunica;

class User extends Authenticatable
{
    use HasFactory, HasRoles, HasSenhaunica, Notifiable, SoftDeletes;

    protected $guard_name = 'senhaunica';

    protected $fillable = [
        'uuid',
        'codpes',
        'name',
        'email',
        'password',
        'local',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
        });

        static::saving(function ($model) {
            if (! $model->exists && ! empty($model->email)) {
                $trashed = static::onlyTrashed()->where('email', $model->email)->first();
                if ($trashed) {
                    $model->exists = true;
                    $model->id = $trashed->id;
                    $model->deleted_at = null;
                }
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function itensCriados(): HasMany
    {
        return $this->hasMany(Item::class, 'criado_por');
    }
}
