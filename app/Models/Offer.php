<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = ['title', 'description', 'occasion', 'image_path', 'discount_type', 'discount_value', 'starts_at', 'ends_at', 'is_active'];
    protected function casts(): array { return ['discount_value' => 'decimal:2', 'starts_at' => 'date', 'ends_at' => 'date', 'is_active' => 'boolean']; }
}
