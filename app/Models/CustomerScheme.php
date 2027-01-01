<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerScheme extends Model
{
    protected $fillable = ['user_id', 'scheme_id', 'status', 'monthly_amount', 'start_date', 'maturity_date', 'admin_notes', 'defaulted_at'];

    protected function casts(): array
    {
        return ['monthly_amount' => 'decimal:2', 'start_date' => 'date', 'maturity_date' => 'date', 'defaulted_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function scheme() { return $this->belongsTo(Scheme::class); }
    public function installments() { return $this->hasMany(SchemeInstallment::class); }

    public function scopeReadyToComplete($query)
    {
        return $query->where('status', 'active')
            ->whereDate('maturity_date', '<=', today())
            ->whereHas('installments')
            ->whereDoesntHave('installments', fn ($installments) => $installments->where('status', '!=', 'paid'));
    }
}
