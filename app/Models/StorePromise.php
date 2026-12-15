<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorePromise extends Model
{
    protected $fillable = ['icon', 'title', 'description', 'sort_order', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
}
