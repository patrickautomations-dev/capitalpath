<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'fname', 'lname', 'email', 'phone', 'currency', 'country', 'password', 'is_admin', 'is_suspended', 'main_balance', 'profit_balance', 'total_investment', 'current_investment', 'pending_investment', 'total_withdrawals', 'pending_withdraw', 'referral_earn', 'current_plan', 'pending_copy', 'total_copy', 'active_copy'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'bool',
            'is_suspended' => 'bool',
            'main_balance' => 'decimal:2',
            'profit_balance' => 'decimal:2',
            'total_investment' => 'decimal:2',
            'current_investment' => 'decimal:2',
            'pending_investment' => 'decimal:2',
            'total_withdrawals' => 'decimal:2',
            'pending_withdraw' => 'decimal:2',
            'referral_earn' => 'decimal:2',
            'pending_copy' => 'decimal:2',
            'total_copy' => 'decimal:2',
            'active_copy' => 'decimal:2',
        ];
    }

    public function requests(): HasMany
    {
        return $this->hasMany(UserRequest::class);
    }
}
