<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $fillable = [
      'cargo_name',
      'description',
      'hsn_code',
      'active',
    ];
}
