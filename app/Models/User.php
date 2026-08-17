<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Memberitahu sistem bahwa User punya banyak Surat Jalan
    public function deliveryOrders(): HasMany
    {
        return $this->hasMany(DeliveryOrder::class);
    }

    // Memberitahu sistem bahwa User punya banyak Pengajuan Dana
    public function fundRequests(): HasMany
    {
        return $this->hasMany(FundRequest::class);
    }

    // Pintasan untuk mengecek apakah yang login ini Bos/Manajer
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    // Pengatur arah jalan setelah login
    public function redirectPath(): string
    {
        return match ($this->role) {
            'manager'        => route('dashboard'),
            'staff_logistic' => route('delivery_orders.index'),
            'staff_finance'  => route('fund_requests.index'),
            default          => route('dashboard'),
        };
    }
}