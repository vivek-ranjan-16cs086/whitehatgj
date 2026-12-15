<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['scheme_installment_id', 'recorded_by', 'receipt_number', 'gateway_order_id', 'amount', 'mode', 'status', 'transaction_id', 'paid_at', 'remarks'];
    protected function casts(): array { return ['amount' => 'decimal:2', 'paid_at' => 'datetime']; }
    public function installment() { return $this->belongsTo(SchemeInstallment::class, 'scheme_installment_id'); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }
}
