<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'borrowed_at',
        'due_at',
        'returned_at',
        'fine_amount',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_at' => 'date',
            'returned_at' => 'date',
            'fine_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('returned_at');
    }

    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }

    public function isOverdue(): bool
    {
        return ! $this->isReturned() && $this->lateDays() > 0;
    }

    public function lateDays(): int
    {
        $due = $this->due_at->copy()->startOfDay();
        $end = ($this->returned_at ?? today())->copy()->startOfDay();

        if ($end->lessThanOrEqualTo($due)) {
            return 0;
        }

        return (int) round($due->diffInDays($end, true));
    }

    public function fineAmount(): int
    {
        if ($this->isReturned()) {
            return (int) $this->fine_amount;
        }

        return $this->lateDays() * Setting::current()->fine_per_day;
    }

    public function chargeFine(?Carbon $returnedAt = null): int
    {
        $this->returned_at = ($returnedAt ?? now())->toDateString();
        $this->fine_amount = $this->lateDays() * Setting::current()->fine_per_day;

        return $this->fine_amount;
    }
}
