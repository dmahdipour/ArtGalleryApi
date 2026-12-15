<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Comment extends Model
{
    use LogsActivity;

    protected $fillable = [
        'project_id', 'user_id', 'parent_id', 'name', 'contact',
        'sender_name', 'content', 'mention_ids', 'is_published', 'is_read',
    ];

    protected function casts(): array
    {
        return [
            'mention_ids' => 'array',
            'is_published' => 'boolean',
            'is_read' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->with(['user.member', 'replies']);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['project_id', 'user_id', 'parent_id', 'content', 'mention_ids'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->user?->member?->name_fa
            ?: $this->user?->name
            ?: $this->name
            ?: 'کاربر';
    }
}
