<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Taak extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'taken';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'Id';

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'Id';
    }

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
        'CategorieId',
        'Titel',
        'Omschrijving',
        'Status',
        'Startdatum',
        'Einddatum',
        'Prioriteit',
        'Verwijderd_op',
        'IsActief',
        'Opmerking',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'Startdatum' => 'date',
        'Einddatum' => 'date',
        'Verwijderd_op' => 'datetime',
        'IsActief' => 'boolean',
        'AangemaaktDatum' => 'datetime',
        'GewijzigdDatum' => 'datetime',
    ];

    /**
     * Status options
     */
    const STATUS_TODO = 'todo';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_DONE = 'done';

    /**
     * Priority options
     */
    const PRIORITY_LAAG = 'laag';
    const PRIORITY_NORMAAL = 'normaal';
    const PRIORITY_HOOG = 'hoog';

    /**
     * Get the user that owns the task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserId');
    }

    /**
     * Get the category that owns the task.
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'CategorieId');
    }

    /**
     * Get the subtaken for the task.
     */
    public function subtaken(): HasMany
    {
        return $this->hasMany(Subtaak::class, 'TaakId');
    }

    /**
     * Get completed subtasks.
     */
    public function voltooideSubtaken(): HasMany
    {
        return $this->subtaken()->where('IsVoltooid', true);
    }

    /**
     * Scope a query to only include active tasks.
     */
    public function scopeActive($query)
    {
        return $query->where('IsActief', true)->whereNull('Verwijderd_op');
    }

    /**
     * Scope a query to only include tasks for a specific user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('UserId', $userId);
    }

    /**
     * Scope a query to only include tasks with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('Status', $status);
    }

    /**
     * Scope a query to only include tasks with a specific priority.
     */
    public function scopeWithPriority($query, $priority)
    {
        return $query->where('Prioriteit', $priority);
    }

    /**
     * Scope a query to only include deleted tasks (soft delete).
     */
    public function scopeDeleted($query)
    {
        return $query->whereNotNull('Verwijderd_op');
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeInCategory($query, $categoryId)
    {
        return $query->where('CategorieId', $categoryId);
    }

    /**
     * Calculate the completion percentage based on subtasks.
     */
    public function getVoltooiingsPercentageAttribute()
    {
        $totalSubtaken = $this->subtaken()->count();
        
        if ($totalSubtaken === 0) {
            return $this->Status === self::STATUS_DONE ? 100 : 0;
        }

        $voltooideSubtaken = $this->voltooideSubtaken()->count();
        
        return round(($voltooideSubtaken / $totalSubtaken) * 100);
    }
    
    /**
     * Get completion percentage via accessor
     */
    public function getVoltooiingsPercentageAccessorAttribute()
    {
        return $this->VoltooiingsPercentage;
    }

    /**
     * Soft delete the task.
     */
    public function softDelete()
    {
        $this->update([
            'Verwijderd_op' => now(),
            'IsActief' => false
        ]);
    }

    /**
     * Restore a soft deleted task.
     */
    public function restore()
    {
        $this->update([
            'Verwijderd_op' => null,
            'IsActief' => true
        ]);
    }
}