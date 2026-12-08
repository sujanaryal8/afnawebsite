<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsEvent extends Model
{
    protected $fillable = [
        'category', 'title', 'photo', 'meta', 'icon', 'description',
        'link_text', 'link_url', 'header_style', 'external', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['external' => 'boolean'];
    }
}
