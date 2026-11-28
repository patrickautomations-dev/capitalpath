<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserRequestFactory extends Factory
{
    protected $model = UserRequest::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => UserRequest::TYPE_DEPOSIT,
            'status' => UserRequest::STATUS_PENDING,
            'title' => fake()->sentence(3),
            'amount' => fake()->randomFloat(2, 100, 10000),
            'method' => fake()->randomElement(['USDT (TRC20)', 'Bitcoin Withdrawal', 'Account balance']),
            'details' => fake()->sentence(),
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => UserRequest::STATUS_ACCEPTED,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => UserRequest::STATUS_REJECTED,
            'reviewed_at' => now(),
        ]);
    }
}
