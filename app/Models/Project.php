<?php

namespace App\Models;

use App\Observers\ProjectObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

#[ObservedBy([ProjectObserver::class])]
class Project extends Model
{
    use LogsActivity, HasUuids;

    protected $fillable = [
        'uuid', 'member_id', 'name_fa', 'name_en', 'technique_id', 'style_id', 'subject_id',
        'image', 'thumbnail', 'height', 'width', 'year', 'artist_description', 'description',
        'about', 'signature', 'status', 'theme',
        'price', 'available', 'location', 'address', 'phone', 'sell_description'
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function technique(): BelongsTo
    {
        return $this->belongsTo(Technique::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function style(): BelongsTo
    {
        return $this->belongsTo(Style::class);
    }

    public function galleries(): BelongsToMany
    {
        return $this->belongsToMany(Gallery::class)
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function galleryProjects(): HasMany
    {
        return $this->hasMany(GalleryProject::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'uuid', 'member_id', 'name_fa', 'name_en', 'technique_id', 'style_id', 'subject_id',
                'image', 'thumbnail', 'height', 'width', 'year', 'artist_description', 'description',
                'about', 'signature', 'status', 'theme',
                'price', 'available', 'location', 'address', 'phone', 'sell_description'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
