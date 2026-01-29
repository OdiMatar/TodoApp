<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the categories for the user.
     */
    public function categorieen(): HasMany
    {
        return $this->hasMany(Categorie::class, 'UserId');
    }

    /**
     * Get the active categories for the user.
     */
    public function actieveCategorien(): HasMany
    {
        return $this->categorieen()->active();
    }

    /**
     * Get the tasks for the user.
     */
    public function taken(): HasMany
    {
        return $this->hasMany(Taak::class, 'UserId');
    }

    /**
     * Get the active tasks for the user.
     */
    public function actieveTaken(): HasMany
    {
        return $this->taken()->active();
    }

    /**
     * Get the API tokens for the user.
     */
    public function apiTokens(): HasMany
    {
        return $this->hasMany(ApiToken::class, 'UserId');
    }

    /**
     * Get the active API tokens for the user.
     */
    public function activeApiTokens(): HasMany
    {
        return $this->apiTokens()->active();
    }
}
