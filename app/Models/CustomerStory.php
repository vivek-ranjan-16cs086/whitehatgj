<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerStory extends Model
{
    protected $fillable = ['customer_name', 'quote', 'rating', 'location', 'sort_order', 'is_active'];
    protected function casts(): array { return ['rating' => 'integer', 'is_active' => 'boolean']; }
}
