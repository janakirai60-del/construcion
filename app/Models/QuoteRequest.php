<?php

namespace App\Models;

use App\Services\WhatsAppService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRequest extends Model
{
    public const STATUSES = ['New', 'Under Review', 'Contacted', 'Approved', 'Completed', 'Rejected'];

    protected $fillable = [
        'name', 'email', 'phone', 'service_type', 'service_id', 'budget_range',
        'location', 'preferred_date', 'message', 'status',
        'admin_notes', 'last_replied_at', 'handled_by',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'last_replied_at' => 'datetime',
        ];
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        return WhatsAppService::linkTo(
            $this->phone,
            'Hi '.$this->name.', thanks for your '.$this->service_type.' quote request with Mandala Construction. We are reviewing your project details.'
        );
    }

    public function getHasReplyAttribute(): bool
    {
        return $this->last_replied_at !== null;
    }
}
