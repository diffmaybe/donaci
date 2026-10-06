<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_id',
        'campaign_update_id',
        'recipient_email',
        'email_type',
        'subject',
        'mailketing_message_id',
        'delivery_status',
        'error_message',
    ];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function campaignUpdate(): BelongsTo
    {
        return $this->belongsTo(CampaignUpdate::class);
    }
}
