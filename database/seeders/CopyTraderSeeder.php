<?php

namespace Database\Seeders;

use App\Models\CopyTrader;
use Illuminate\Database\Seeder;

class CopyTraderSeeder extends Seeder
{
    public function run(): void
    {
        $traders = [
            ['id' => 1, 'name' => 'Ben Crypto', 'handle' => '@BenCrypto', 'image' => 'ben-crypto.jpeg', 'return_rate' => '97%', 'followers' => 47487, 'copiers' => 17487, 'accuracy' => '97.65%', 'trading_style' => 'Swing trading', 'markets' => 'Crypto'],
            ['id' => 2, 'name' => 'Bitbull', 'handle' => '@Bitbull', 'image' => 'bitbull.jpeg', 'return_rate' => '91%', 'followers' => 46843, 'copiers' => 15840, 'accuracy' => '97%', 'trading_style' => 'Scalping', 'markets' => 'Crypto'],
            ['id' => 5, 'name' => 'Crypto Crush', 'handle' => '@CryptoCrush', 'image' => 'crypto-crush.jpeg', 'return_rate' => '96.90%', 'followers' => 54043, 'copiers' => 19316, 'accuracy' => '97%', 'trading_style' => 'Swing trading', 'markets' => 'Crypto'],
            ['id' => 6, 'name' => 'Crypto Hulk', 'handle' => '@CryptoHulk', 'image' => 'crypto-hulk.jpg', 'return_rate' => '95.79%', 'followers' => 64071, 'copiers' => 27122, 'accuracy' => '96%', 'trading_style' => 'Position trading', 'markets' => 'Crypto'],
            ['id' => 7, 'name' => 'Crypto Jack', 'handle' => '@CryptoJack', 'image' => 'crypto-jack.jpeg', 'return_rate' => '98.95%', 'followers' => 78653, 'copiers' => 57983, 'accuracy' => '98%', 'trading_style' => 'Swing trading', 'markets' => 'Crypto'],
            ['id' => 8, 'name' => 'Crypto Kid', 'handle' => '@CryptoKid', 'image' => 'crypto-kid.jpeg', 'return_rate' => '94%', 'followers' => 56265, 'copiers' => 22714, 'accuracy' => '99%', 'trading_style' => 'Scalping', 'markets' => 'Crypto'],
            ['id' => 9, 'name' => 'Cryptoes', 'handle' => '@Cryptoes', 'image' => 'cryptoes.jpeg', 'return_rate' => '90.09%', 'followers' => 54616, 'copiers' => 18320, 'accuracy' => '91%', 'trading_style' => 'Swing trading', 'markets' => 'Crypto'],
            ['id' => 10, 'name' => 'Cryptosage26_AI', 'handle' => '@Cryptosage26AI', 'image' => 'cryptosage26-ai.jpeg', 'return_rate' => '96%', 'followers' => 50099, 'copiers' => 19122, 'accuracy' => '98%', 'trading_style' => 'Algorithmic', 'markets' => 'Crypto'],
            ['id' => 11, 'name' => 'Crypto Daily Trade Signals', 'handle' => '@CryptoDailyTradeSignals', 'image' => 'crypto-daily-trade-signals.jpeg', 'return_rate' => '98%', 'followers' => 39060, 'copiers' => 11348, 'accuracy' => '98%', 'trading_style' => 'Signals', 'markets' => 'Crypto'],
            ['id' => 12, 'name' => 'Giovanni Santostasi', 'handle' => '@GiovanniSantostasi', 'image' => 'giovanni-santostasi.jpeg', 'return_rate' => '99.67%', 'followers' => 53083, 'copiers' => 11713, 'accuracy' => '96%', 'trading_style' => 'Position trading', 'markets' => 'Crypto'],
        ];

        foreach ($traders as $index => $trader) {
            CopyTrader::query()->updateOrCreate(
                ['id' => $trader['id']],
                $trader + ['sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }
}
