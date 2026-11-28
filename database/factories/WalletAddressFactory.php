<?php

namespace Database\Factories;

use App\Models\WalletAddress;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<WalletAddress>
 */
class WalletAddressFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $currency = fake()->randomElement(['BTC', 'USDT', 'ETH', 'BNB']);

        return [
            'code' => 'demo-'.Str::lower($currency).'-'.Str::lower(Str::random(8)),
            'network' => $currency.' '.fake()->randomElement(['Mainnet', 'TRC20', 'ERC20', 'BEP20']),
            'currency' => $currency,
            'address' => 'DEMO'.fake()->sha256(),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}
