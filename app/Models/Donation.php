<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'campaign_id',
        'donor_id',
        'donor_name',
        'donor_email',
        'donor_phone',
        'is_anonymous',
        'prayer_note',
        'donation_amount',
        'unique_code',
        'fee_amount',
        'total_amount',
        'payment_method',
        'payment_channel',
        'payment_status',
        'tripay_reference',
        'tripay_pay_url',
        'tripay_qr_url',
        'tripay_pay_code',
        'expired_at',
        'paid_at',
        'proof_image',
        'proof_uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'donation_amount' => 'decimal:2',
            'unique_code' => 'integer',
            'fee_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'expired_at' => 'datetime',
            'paid_at' => 'datetime',
            'proof_uploaded_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function paymentLogs(): HasMany
    {
        return $this->hasMany(PaymentLog::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    public function getDisplayDonorNameAttribute(): string
    {
        return $this->is_anonymous ? 'Hamba Allah' : $this->donor_name;
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('payment_status', 'pending');
    }

    /**
     * Generate 3-digit unique code (101 - 999) to differentiate manual transfer donations
     */
    public static function generateUniqueCode(float|int $amount, string $channel = 'MANUAL_BSI'): int
    {
        $usedCodes = static::where('payment_channel', $channel)
            ->where('payment_status', 'pending')
            ->where('donation_amount', $amount)
            ->where('created_at', '>=', now()->subDays(3))
            ->pluck('unique_code')
            ->filter()
            ->toArray();

        for ($i = 0; $i < 50; $i++) {
            $code = random_int(101, 999);
            if (! in_array($code, $usedCodes, true)) {
                return $code;
            }
        }

        return random_int(101, 999);
    }
}
