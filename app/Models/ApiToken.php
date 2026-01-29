<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'api_tokens';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'Id';

    /**
     * The name of the "created at" column.
     */
    const CREATED_AT = 'AangemaaktDatum';

    /**
     * The name of the "updated at" column.
     */
    const UPDATED_AT = 'GewijzigdDatum';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'UserId',
        'Naam',
        'Token_Hash',
        'Laatste_Gebruikt_Op',
        'Verloopt_Op',
        'Is_Ingetrokken',
        'IsActief',
        'Opmerking',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'Laatste_Gebruikt_Op' => 'datetime',
        'Verloopt_Op' => 'datetime',
        'Is_Ingetrokken' => 'boolean',
        'IsActief' => 'boolean',
        'AangemaaktDatum' => 'datetime',
        'GewijzigdDatum' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'Token_Hash',
    ];

    /**
     * Get the user that owns the API token.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserId');
    }

    /**
     * Scope a query to only include active tokens.
     */
    public function scopeActive($query)
    {
        return $query->where('IsActief', true)
            ->where('Is_Ingetrokken', false)
            ->where(function ($query) {
                $query->whereNull('Verloopt_Op')
                    ->orWhere('Verloopt_Op', '>', now());
            });
    }

    /**
     * Scope a query to only include expired tokens.
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('Verloopt_Op')
            ->where('Verloopt_Op', '<=', now());
    }

    /**
     * Scope a query to only include revoked tokens.
     */
    public function scopeRevoked($query)
    {
        return $query->where('Is_Ingetrokken', true);
    }

    /**
     * Generate a new API token.
     */
    public static function generateToken(): string
    {
        return Str::random(60);
    }

    /**
     * Create a new API token for a user.
     */
    public static function createForUser(User $user, string $name, ?string $expiresAt = null): array
    {
        $token = self::generateToken();
        
        $apiToken = self::create([
            'UserId' => $user->id,
            'Naam' => $name,
            'Token_Hash' => hash('sha256', $token),
            'Verloopt_Op' => $expiresAt ? now()->parse($expiresAt) : null,
            'IsActief' => true,
            'Is_Ingetrokken' => false,
        ]);

        return [
            'token' => $token,
            'apiToken' => $apiToken
        ];
    }

    /**
     * Find user by token.
     */
    public static function findUserByToken(string $token): ?User
    {
        $hashedToken = hash('sha256', $token);
        
        $apiToken = self::active()
            ->where('Token_Hash', $hashedToken)
            ->first();

        if ($apiToken) {
            // Update last used timestamp
            $apiToken->update(['Laatste_Gebruikt_Op' => now()]);
            return $apiToken->user;
        }

        return null;
    }

    /**
     * Revoke the token.
     */
    public function revoke()
    {
        $this->update([
            'Is_Ingetrokken' => true,
            'IsActief' => false
        ]);
    }

    /**
     * Check if the token is valid.
     */
    public function isValid(): bool
    {
        if ($this->Is_Ingetrokken || !$this->IsActief) {
            return false;
        }

        if ($this->Verloopt_Op && $this->Verloopt_Op <= now()) {
            return false;
        }

        return true;
    }
}