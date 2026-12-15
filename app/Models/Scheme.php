<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    protected $fillable = ['name', 'slug', 'summary', 'duration_months', 'monthly_amount', 'due_day', 'company_benefit', 'terms', 'is_active'];

    protected function casts(): array
    {
        return ['monthly_amount' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function customerSchemes()
    {
        return $this->hasMany(CustomerScheme::class);
    }
}
