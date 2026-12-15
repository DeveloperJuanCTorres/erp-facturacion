<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EcommerceIntegration extends Model
{
    protected $table = 'ecommerce_integrations';

    protected $fillable = [

        'business_id',
        'name',
        'domain',
        'description',

        'token_hash',
        'token_prefix',

        'permissions',

        'is_active',
        'expires_at',
        'last_used_at',

    ];

    protected $hidden = [

        'token_hash',

    ];

    protected $casts = [

        'business_id' => 'integer',

        'permissions' => 'array',

        'is_active' => 'boolean',

        'expires_at' => 'datetime',

        'last_used_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | Empresa vinculada
    |--------------------------------------------------------------------------
    */

    public function business(): BelongsTo
    {
        return $this->belongsTo(
            Business::class,
            'business_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Integraciones activas
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Validar vigencia
    |--------------------------------------------------------------------------
    */

    public function isExpired(): bool
    {
        return $this->expires_at !== null
            && $this->expires_at->lte(now());
    }

    /*
    |--------------------------------------------------------------------------
    | Validar permisos
    |--------------------------------------------------------------------------
    */

    public function hasPermission(string $permission): bool
    {
        return in_array(
            $permission,
            $this->permissions ?? [],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Generar token seguro
    |--------------------------------------------------------------------------
    */

    public static function generateToken(): string
    {
        return 'ftyg_ecom_' . bin2hex(random_bytes(32));
    }

    /*
    |--------------------------------------------------------------------------
    | Generar hash del token
    |--------------------------------------------------------------------------
    */

    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }
}