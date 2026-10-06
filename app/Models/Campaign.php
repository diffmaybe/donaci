<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'banner_image',
        'short_description',
        'story_content',
        'story_images',
        'target_amount',
        'collected_amount',
        'donor_count',
        'start_date',
        'end_date',
        'is_urgent',
        'is_featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'story_images' => 'array',
            'target_amount' => 'decimal:2',
            'collected_amount' => 'decimal:2',
            'donor_count' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_urgent' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CampaignCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function paidDonations(): HasMany
    {
        return $this->hasMany(Donation::class)->where('payment_status', 'paid')->latest();
    }

    public function updates(): HasMany
    {
        return $this->hasMany(CampaignUpdate::class)->latest();
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        $percentage = ($this->collected_amount / $this->target_amount) * 100;

        return min(100, (int) round($percentage));
    }

    public function getDaysLeftAttribute(): ?int
    {
        if (! $this->end_date) {
            return null; // Unlimited / Open-ended
        }

        $now = Carbon::now()->startOfDay();
        $end = Carbon::parse($this->end_date)->startOfDay();

        if ($now->greaterThan($end)) {
            return 0;
        }

        return (int) $now->diffInDays($end);
    }

    public function isExpired(): bool
    {
        if (! $this->end_date) {
            return false;
        }

        return Carbon::parse($this->end_date)->endOfDay()->isPast();
    }

    public function checkAndCloseIfExpired(): bool
    {
        if ($this->status === 'active' && $this->isExpired()) {
            $this->update(['status' => 'closed']);

            return true;
        }

        return false;
    }

    public static function closeAllExpiredCampaigns(): int
    {
        return static::where('status', 'active')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', Carbon::today())
            ->update(['status' => 'closed']);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(function (Builder $q) {
                $q->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', Carbon::today());
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('is_urgent', true);
    }
}
