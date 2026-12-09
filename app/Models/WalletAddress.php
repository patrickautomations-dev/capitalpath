<?php

namespace App\Models;

use Database\Factories\WalletAddressFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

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

    /**
     * @return array<int, array{code: string, network: string, currency: string, address: string, sort_order: int, is_active: bool}>
     */
    public static function defaults(): array
    {
        return [
            [
                'code' => 'btc',
                'network' => 'Bitcoin (BTC)',
                'currency' => 'BTC',
                'address' => 'bc1qdemo9x7k4m2v6t8r0p3s5w7y2u4c6e8a0b1d3',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'usdt-trc20',
                'network' => 'USDT (TRC20)',
                'currency' => 'USDT',
                'address' => 'TDemo7y9uQ4xK2vM8pL3wR5sT1nB6cD0eF',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'usdt-erc20',
                'network' => 'USDT (ERC20)',
                'currency' => 'USDT',
                'address' => '0xDemo42F8A19b3C5d7E601f4A2b8C9D0e1F3a5B7',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'eth',
                'network' => 'Ethereum (ETH)',
                'currency' => 'ETH',
                'address' => '0xDemo91B7c2D4e6F8a0C3b5D7e9F1a2C4b6D8e0F3',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'code' => 'usdt-bep20',
                'network' => 'USDT (BEP20)',
                'currency' => 'USDT',
                'address' => 'bnb1demo5x8y2q4r7t9w1e3u6i0o5p2s4a7d9f1c3',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];
    }

    /**
     * @return Collection<int, self>
     */
    public static function activeForDeposit(): Collection
    {
        $wallets = static::query()->active()->get();

        if ($wallets->isNotEmpty() || static::query()->exists()) {
            return $wallets;
        }

        return collect(static::defaults())->map(fn (array $wallet): self => new self($wallet));
    }

    public static function resolveForDeposit(string $code): ?self
    {
        $wallet = static::query()->active()->where('code', $code)->first();

        if ($wallet !== null) {
            return $wallet;
        }

        if (static::query()->exists()) {
            return null;
        }

        $default = collect(static::defaults())->firstWhere('code', $code);

        return $default !== null ? new self($default) : null;
    }
}
