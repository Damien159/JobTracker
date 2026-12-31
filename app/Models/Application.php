<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Database\Factories\ApplicationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Application extends Model
{
    /** @use HasFactory<ApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'contact_id',
        'job_title',
        'application_date',
        'job_posting_url',
        'notes',
        'tags',
        'desired_salary',
        'application_type',
        'source',
    ];

    protected $casts = [
        'application_date' => 'date',
        'desired_salary' => 'decimal:2',
    ];

    /**
     * Seit mehreren Tagen beworben und noch ohne Rückmeldung
     *
     * @param  Builder<covariant static>  $query
     */
    public function scopeAwaitingReply(Builder $query): void
    {
        $query->whereDate('application_date', '<=', now()->subDays(config()->integer('reminders.after_days')))
            ->whereDoesntHave('statusHistories', fn (Builder $q) => $q->where('status', '!=', 'beworben'));
    }

    protected static function booted(): void
    {
        static::deleted(function (Application $application) {
            Storage::disk('local')->deleteDirectory('application-documents/'.$application->id);
        });
    }

    /**
     * @phpstan-return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @phpstan-return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * @phpstan-return BelongsTo<Contact, $this>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * @phpstan-return HasMany<ApplicationStatusHistory, $this>
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)->orderByDesc('changed_at')->orderByDesc('id');
    }

    /**
     * @phpstan-return HasMany<ApplicationDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function currentStatus(): ?string
    {
        return $this->statusHistories()->first()?->status;
    }

    /** Neuen Status im Verlauf festhalten; der neueste Eintrag ist der aktuelle Status */
    public function recordStatus(ApplicationStatus $status): ApplicationStatusHistory
    {
        return $this->statusHistories()->create([
            'status' => $status->value,
            'changed_at' => now(),
        ]);
    }
}
