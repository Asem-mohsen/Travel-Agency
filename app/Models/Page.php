<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Page extends Model implements HasMedia
{
    use HasImages, HasTranslations, SoftDeletes;

    protected $fillable = ['slug', 'title', 'intro', 'body', 'status', 'meta_title', 'meta_description'];

    public array $translatable = ['title', 'intro', 'body', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return ['status' => PublishStatus::class];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile()->acceptsMimeTypes(self::IMAGE_MIMES);
    }
}
