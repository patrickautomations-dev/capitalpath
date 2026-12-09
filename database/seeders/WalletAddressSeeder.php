<?php

namespace Database\Seeders;

use App\Models\WalletAddress;
use Illuminate\Database\Seeder;

class WalletAddressSeeder extends Seeder
{
    public function run(): void
    {
        foreach (WalletAddress::defaults() as $wallet) {
            WalletAddress::updateOrCreate(['code' => $wallet['code']], $wallet);
        }
    }
}
