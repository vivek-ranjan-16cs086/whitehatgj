<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchemeInstallment extends Model
{
    protected $fillable = ['customer_scheme_id', 'installment_number', 'due_date', 'amount', 'status'];
    protected function casts(): array { return ['due_date' => 'date', 'amount' => 'decimal:2']; }
    public function customerScheme() { return $this->belongsTo(CustomerScheme::class); }
    public function payments() { return $this->hasMany(Payment::class); }

    public function paymentState(): string
    {
        return match (true) {
            $this->status === 'paid' => 'paid',
            $this->due_date->isToday() => 'due',
            $this->due_date->isPast() => 'missed',
            default => 'upcoming',
        };
    }

    public function isPayable(): bool
    {
        return $this->customerScheme?->status !== 'defaulted'
            && in_array($this->paymentState(), ['due', 'missed'], true);
    }
}
