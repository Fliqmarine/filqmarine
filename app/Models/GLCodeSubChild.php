<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GLCodeSubChild extends Model
{
    protected $fillable = [
        'gl_code_parent_id',
        'gl_code_child_id',
        'name',
        'code',
        'status',
    ];

    public function glCodeParent(): BelongsTo
    {
        return $this->belongsTo(GLCodeParent::class,'gl_code_parent_id');
    }

    public function glCodeChild(): BelongsTo
    {
        return $this->belongsTo(GLCodeChild::class,'gl_code_child_id');
    }
}
