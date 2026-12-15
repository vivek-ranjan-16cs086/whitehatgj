<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchemeEnquiry extends Model
{
    protected $fillable = ['scheme_id', 'user_id', 'name', 'phone', 'email', 'message', 'status'];
    public function scheme() { return $this->belongsTo(Scheme::class); }
}
