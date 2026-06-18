<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['title','slug','excerpt','image_path','published_at','is_featured'];
    protected function casts(): array { return ['published_at'=>'datetime','is_featured'=>'boolean']; }
}
