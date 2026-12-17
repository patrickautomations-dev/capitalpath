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
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'username', 'fname', 'lname', 'email', 'avatar_path', 'phone', 'currency', 'country', 'city', 'state', 'zip_code', 'password', 'is_admin', 'is_suspended', 'main_balance', 'profit_balance', 'total_investment', 'current_investment', 'pending_investment', 'total_withdrawals', 'pending_withdraw', 'referral_earn', 'current_plan', 'pending_copy', 'total_copy', 'active_copy', 'kyc_status', 'kyc_legal_name', 'kyc_date_of_birth', 'kyc_nationality', 'kyc_occupation', 'kyc_source_of_funds', 'kyc_address', 'kyc_document_type', 'kyc_document_number', 'kyc_document_front_path', 'kyc_document_back_path', 'kyc_selfie_path', 'kyc_document_expiry', 'kyc_submitted_at', 'kyc_approved_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const WITHDRAWAL_FEE_RATE = 0.05;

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
            'kyc_date_of_birth' => 'date',
            'kyc_document_expiry' => 'date',
            'kyc_submitted_at' => 'datetime',
            'kyc_approved_at' => 'datetime',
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

    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    public static function withdrawalFee(float $amount): float
    {
        return round(max($amount, 0) * self::WITHDRAWAL_FEE_RATE, 2);
    }

    public static function withdrawalTotal(float $amount): float
    {
        return round(max($amount, 0) + self::withdrawalFee($amount), 2);
    }

    public function maxWithdrawalAmount(): float
    {
        return floor(((float) $this->main_balance / (1 + self::WITHDRAWAL_FEE_RATE)) * 100) / 100;
    }

    public function kycStatusLabel(): string
    {
        return match ($this->kyc_status) {
            'approved' => 'Approved',
            'pending' => 'Pending',
            'rejected' => 'Rejected',
            'unverified' => 'Not provided',
            default => 'Not provided',
        };
    }
}
