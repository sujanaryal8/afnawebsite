<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ambassador extends Model
{
    protected $fillable = [
        'name', 'short_name', 'host_mission', 'host_label', 'badge', 'photo',
        'role_line', 'sub_line', 'summary', 'tag', 'bio', 'full_post', 'gradient', 'sort_order',
    ];
}
