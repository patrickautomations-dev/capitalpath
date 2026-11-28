<?php

namespace Database\Seeders;

use App\Models\WalletAddress;
use Illuminate\Database\Seeder;

class WalletAddressSeeder extends Seeder
{
    public function run(): void
    {
        $wallets = [
            [
                'code' => 'btc',
                'network' => 'Bitcoin (BTC)',
                'currency' => 'BTC',
                'address' => 'bc1qdemo9x7k4m2v6t8r0p3s5w7y2u4c6e8a0b1d3',
                'sort_order' => 1,
            ],
            [
                'code' => 'usdt-trc20',
                'network' => 'USDT (TRC20)',
                'currency' => 'USDT',
                'address' => 'TDemo7y9uQ4xK2vM8pL3wR5sT1nB6cD0eF',
                'sort_order' => 2,
            ],
            [
                'code' => 'usdt-erc20',
                'network' => 'USDT (ERC20)',
                'currency' => 'USDT',
                'address' => '0xDemo42F8A19b3C5d7E601f4A2b8C9D0e1F3a5B7',
                'sort_order' => 3,
            ],
            [
                'code' => 'eth',
                'network' => 'Ethereum (ETH)',
                'currency' => 'ETH',
                'address' => '0xDemo91B7c2D4e6F8a0C3b5D7e9F1a2C4b6D8e0F3',
                'sort_order' => 4,
            ],
            [
                'code' => 'usdt-bep20',
                'network' => 'USDT (BEP20)',
                'currency' => 'USDT',
                'address' => 'bnb1demo5x8y2q4r7t9w1e3u6i0o5p2s4a7d9f1c3',
                'sort_order' => 5,
            ],
        ];

        foreach ($wallets as $wallet) {
            WalletAddress::updateOrCreate(['code' => $wallet['code']], $wallet);
        }
    }
}
