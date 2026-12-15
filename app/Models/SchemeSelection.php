<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SchemeSelection extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $fillable = ['user_id', 'scheme_id', 'monthly_amount'];

    public function scheme()
    {
        return $this->belongsTo(Scheme::class);
    }

    public static function fromRequest(Request $request): self
    {
        $id = $request->validate(['scheme_id' => 'required|integer'])['scheme_id'];
        $scheme = Scheme::where('is_active', true)->find($id);
        if (!$scheme) {
            throw ValidationException::withMessages(['scheme_id' => 'This plan is no longer available. Please choose another.']);
        }

        $amount = $scheme->monthly_amount ?? $request->validate([
            'monthly_amount' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:10000000'],
        ])['monthly_amount'];

        return new self(['scheme_id' => $scheme->id, 'monthly_amount' => $amount]);
    }

    public function rememberFor(User $customer): void
    {
        self::upsert([[
            'user_id' => $customer->id,
            'scheme_id' => $this->scheme_id,
            'monthly_amount' => $this->monthly_amount,
        ]], ['user_id'], ['scheme_id', 'monthly_amount']);
    }
}
