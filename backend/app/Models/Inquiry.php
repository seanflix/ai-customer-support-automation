<?php

namespace App\Models;

use App\Enums\InquiryCategory;
use App\Enums\InquiryPriority;
use App\Enums\InquiryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Inquiry extends Model
{
    protected $fillable = [
        'customer_id',
        'subject',
        'message',
        'source',
        'category',
        'intent',
        'priority',
        'ai_confidence',
        'ai_summary',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'category' => InquiryCategory::class,
            'priority' => InquiryPriority::class,
            'status' => InquiryStatus::class,
            'ai_confidence' => 'decimal:4',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function lead(): HasOne
    {
        return $this->hasOne(Lead::class);
    }

    public function supportTicket(): HasOne
    {
        return $this->hasOne(SupportTicket::class);
    }

    public function automationRuns(): HasMany
    {
        return $this->hasMany(AutomationRun::class);
    }
}
