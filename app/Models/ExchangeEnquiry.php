<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeEnquiry extends Model
{
    protected $fillable = ['user_id', 'name', 'phone', 'metal', 'estimated_weight', 'purity', 'image_path', 'status', 'staff_remarks', 'final_valuation'];
}
