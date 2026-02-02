<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PreAlertRevision extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'pre_alert_id',
        'comment',
        'updated_by',
        'created_by',
        'revision',
    ];

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('pre_alert_advice')
            ->singleFile();
        $this
            ->addMediaCollection('pre_alert_shipping')
            ->singleFile();
    }
}
