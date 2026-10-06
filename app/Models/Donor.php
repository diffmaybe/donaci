<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'total_donated',
        'donation_count',
        'is_subscribed',
    ];

    protected function casts(): array
    {
        return [
            'total_donated' => 'decimal:2',
            'donation_count' => 'integer',
            'is_subscribed' => 'boolean',
        ];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
