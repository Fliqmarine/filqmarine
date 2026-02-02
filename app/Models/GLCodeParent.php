<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GLCodeParent extends Model
{
    protected $fillable = [
      'name',
      'code',
      'type',
      'status',
    ];
}
