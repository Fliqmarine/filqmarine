<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class EmailAlert extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'updated_by',
        'created_by',
        'manifest_id',
        'stock_entry_id',
        'pre_alert_id',
        'subject',
        'cc_mail',
        'content',
        'is_from_manifest',
        'is_from_manifest_remainder',
        'is_from_pre_alert',
        'is_from_prealert_remainder',
        'is_from_stock_remainder',
        'reply_to',
        'send_to',
    ];

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('manifest_mail_doc')
            ->singleFile();
        $this
            ->addMediaCollection('pre_alert_mail_doc');
    }
}
