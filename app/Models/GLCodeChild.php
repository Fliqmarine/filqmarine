<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GLCodeChild extends Model
{
    protected $fillable = [
        'gl_code_parent_id',
        'name',
        'code',
        'status',
    ];

    public function glCodeParent(): BelongsTo
    {
        return $this->belongsTo(GLCodeParent::class,'gl_code_parent_id');
    }
}
