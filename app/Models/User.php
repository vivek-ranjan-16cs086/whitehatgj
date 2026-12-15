<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'role' => 'customer',
        'kyc_status' => 'details',
        'is_active' => true,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'date_of_birth',
        'marital_status',
        'anniversary_date',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'kyc_document',
        'kyc_reason',
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'kyc_document' => 'encrypted:array',
            'kyc_submitted_at' => 'datetime',
            'kyc_reviewed_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'anniversary_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function canEnrol(): bool
    {
        return $this->role === 'customer' && $this->is_active && $this->phone_verified_at && $this->kyc_status === 'verified';
    }

    public function adminPhotoPath(): string
    {
        return 'admin-photos/'.$this->getKey().'.jpg';
    }

    public function customerSchemes()
    {
        return $this->hasMany(CustomerScheme::class);
    }

    public function notifications()
    {
        return $this->hasMany(CustomerNotification::class);
    }
}
