<?php

namespace Database\Factories;

use App\Models\CopyTrader;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CopyTrader>
 */
class CopyTraderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->name();

        return [
            'name' => $name,
            'handle' => '@'.Str::slug($name, ''),
            'image' => null,
            'return_rate' => fake()->numberBetween(80, 99).'%',
            'accuracy' => fake()->numberBetween(90, 99).'.'.fake()->numberBetween(10, 99).'%',
            'followers' => fake()->numberBetween(1000, 90000),
            'copiers' => fake()->numberBetween(100, 50000),
            'trading_style' => fake()->randomElement(['Swing trading', 'Scalping', 'Position trading']),
            'markets' => fake()->randomElement(['Crypto', 'Forex', 'Indices']),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
