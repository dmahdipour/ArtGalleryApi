<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SupportTicket extends Model
{
    use LogsActivity;

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'phone',
        'email',
        'subject',
        'status',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class)
            ->orderBy('created_at');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(SupportMessage::class)->latestOfMany();
    }

    public function isGuest(): bool
    {
        return $this->user_id === null;
    }

    public function isCallback(): bool
    {
        return $this->type === 'callback';
    }

    public function getContactNameAttribute(): ?string
    {
        return $this->user?->member?->name_fa ?? $this->name;
    }

    public function getContactPhoneAttribute(): ?string
    {
        return $this->user?->member?->phone ?? $this->phone;
    }

    public function getContactEmailAttribute(): ?string
    {
        return $this->user?->email ?? $this->email;
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['user_id','type','name','phone','email','subject','status','last_message_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}