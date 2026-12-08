<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommitteeMember extends Model
{
    protected $table = 'executive_committee';

    protected $fillable = [
        'name', 'role', 'subtitle', 'photo', 'badge_color', 'is_president', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_president' => 'boolean'];
    }
}
