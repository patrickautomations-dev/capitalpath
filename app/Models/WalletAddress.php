<?php

namespace App\Models;

use Database\Factories\WalletAddressFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletAddress extends Model
{
    /** @use HasFactory<WalletAddressFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'network',
        'currency',
        'address',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'bool',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
