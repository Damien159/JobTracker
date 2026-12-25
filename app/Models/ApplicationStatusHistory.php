<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationStatusHistory extends Model
{
    protected $fillable = ['application_id', 'status', 'changed_at', 'notes'];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    /**
     * @phpstan-return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
