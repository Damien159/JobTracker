<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = ['name', 'website', 'notes'];

    // Nur Einträge, die in eigenen Bewerbungen vorkommen
    public function scopeOwnedBy(Builder $query, int|string|null $userId): void
    {
        $query->whereHas('applications', fn (Builder $q) => $q->where('user_id', $userId));
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * @return HasMany<\App\Models\Application, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
