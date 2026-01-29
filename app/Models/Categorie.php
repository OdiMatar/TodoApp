<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'categorieen';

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
        'kleur_hex',
        'IsActief',
        'Opmerking',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'IsActief' => 'boolean',
        'AangemaaktDatum' => 'datetime',
        'GewijzigdDatum' => 'datetime',
    ];

    /**
     * Get the user that owns the category.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserId');
    }

    /**
     * Get the taken for the category.
     */
    public function taken(): HasMany
    {
        return $this->hasMany(Taak::class, 'CategorieId');
    }

    /**
     * Scope a query to only include active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('IsActief', true);
    }

    /**
     * Scope a query to only include categories for a specific user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('UserId', $userId);
    }
}