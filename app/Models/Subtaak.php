<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subtaak extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'subtaken';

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
        'TaakId',
        'Titel',
        'IsVoltooid',
        'VoltooidOp',
        'sortering',
        'IsActief',
        'Opmerking',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'IsVoltooid' => 'boolean',
        'VoltooidOp' => 'datetime',
        'IsActief' => 'boolean',
        'AangemaaktDatum' => 'datetime',
        'GewijzigdDatum' => 'datetime',
    ];

    /**
     * Get the task that owns the subtask.
     */
    public function taak(): BelongsTo
    {
        return $this->belongsTo(Taak::class, 'TaakId');
    }

    /**
     * Scope a query to only include active subtasks.
     */
    public function scopeActive($query)
    {
        return $query->where('IsActief', true);
    }

    /**
     * Scope a query to only include completed subtasks.
     */
    public function scopeCompleted($query)
    {
        return $query->where('IsVoltooid', true);
    }

    /**
     * Scope a query to only include pending subtasks.
     */
    public function scopePending($query)
    {
        return $query->where('IsVoltooid', false);
    }

    /**
     * Scope to order by sorting field.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sortering');
    }

    /**
     * Mark the subtask as completed.
     */
    public function markAsCompleted()
    {
        $this->update([
            'IsVoltooid' => true,
            'VoltooidOp' => now()
        ]);
    }

    /**
     * Mark the subtask as pending.
     */
    public function markAsPending()
    {
        $this->update([
            'IsVoltooid' => false,
            'VoltooidOp' => null
        ]);
    }
}