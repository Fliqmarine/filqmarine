<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ManifestRevision extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'manifest_id',
        'comment',
        'created_by',
        'updated_by',
        'revision',
    ];

    function registerMediaCollections(): void
    {
        $this->addMediaCollection('manifest_revision')
            ->singleFile();
    }
}
