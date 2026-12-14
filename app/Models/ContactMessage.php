<?php

namespace App\Models;

use App\Services\WhatsAppService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message', 'is_read', 'handled_by',
        'admin_notes', 'last_replied_at',
    ];

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'last_replied_at' => 'datetime',
        ];
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        return WhatsAppService::linkTo(
            $this->phone,
            'Hi '.$this->name.', thanks for contacting Mandala Construction about “'.$this->subject.'”. We are replying to your enquiry.'
        );
    }

    public function getHasReplyAttribute(): bool
    {
        return $this->last_replied_at !== null;
    }
}
