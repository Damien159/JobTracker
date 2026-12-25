<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $fillable = ['company_id', 'name', 'email', 'phone', 'position'];

    // Nur Einträge, die in eigenen Bewerbungen vorkommen
    /**
     * @param  Builder<covariant static>  $query
     */
    public function scopeOwnedBy(Builder $query, int|string|null $userId): void
    {
        $query->whereHas('applications', fn (Builder $q) => $q->where('user_id', $userId));
    }

    /**
     * @return BelongsTo<\App\Models\Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * @return HasMany<\App\Models\Application, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
