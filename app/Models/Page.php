<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'identifier',
        'template',
        'slug',
        'meta_title',
        'meta_tag',
        'meta_keywords',
        'meta_description',
    ];
}
