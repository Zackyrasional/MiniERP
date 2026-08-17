<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundRequest extends Model
{
    use HasFactory;

    // Daftar kolom yang diizinkan untuk diisi data
    protected $fillable = ['user_id', 'amount', 'purpose', 'receipt_image', 'status'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    // Memberitahu sistem siapa pembuat pengajuan dana ini
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}