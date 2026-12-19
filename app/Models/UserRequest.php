<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRequest extends Model
{
    use HasFactory;

    public const TYPE_DEPOSIT = 'deposit';

    public const TYPE_WITHDRAWAL = 'withdrawal';

    public const TYPE_INVESTMENT = 'investment';

    public const TYPE_KYC = 'kyc';

    public const TYPE_TICKET = 'ticket';

    public const TYPE_COPY_TRADER = 'copy_trader';

    public const TYPE_CONTACT = 'contact';

    public const TYPE_NEWSLETTER = 'newsletter';

    public const TYPE_CREDIT = 'credit';

    public const TYPE_PROFIT = 'profit';

    public const TYPE_DEDUCT = 'deduct';

    public const TYPE_LOSS = 'loss';

    public const TYPE_ADMIN_ACTIVITY = 'admin_activity';

    public const TYPE_COMMISSION = 'commission';

    public const TYPE_INTEREST = 'interest';

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'type',
        'status',
        'title',
        'amount',
        'method',
        'details',
        'meta',
        'proof_path',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'meta' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function withdrawalFee(): float
    {
        $storedFee = is_array($this->meta) && isset($this->meta['withdrawal_fee'])
            ? (float) $this->meta['withdrawal_fee']
            : User::withdrawalFee((float) $this->amount);

        return round(max($storedFee, 0), 2);
    }

    public function withdrawalTotal(): float
    {
        return round((float) $this->amount + $this->withdrawalFee(), 2);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_DEPOSIT => 'Deposit',
            self::TYPE_WITHDRAWAL => 'Withdrawal',
            self::TYPE_INVESTMENT => 'Investment',
            self::TYPE_KYC => 'KYC',
            self::TYPE_TICKET => 'Ticket',
            self::TYPE_COPY_TRADER => 'Copy Trader',
            self::TYPE_CONTACT => 'Contact',
            self::TYPE_NEWSLETTER => 'Newsletter',
            self::TYPE_CREDIT => 'Credit',
            self::TYPE_PROFIT => 'Profit',
            self::TYPE_DEDUCT => 'Deduct',
            self::TYPE_LOSS => 'Loss',
            self::TYPE_ADMIN_ACTIVITY => 'Admin Activity',
            self::TYPE_COMMISSION => 'Commission',
            self::TYPE_INTEREST => 'Interest',
            default => ucfirst(str_replace('_', ' ', (string) $this->type)),
        };
    }

    public function statusLabel(): string
    {
        return ucfirst((string) $this->status);
    }

    public function investmentNextPaymentDate(): ?string
    {
        $storedDate = data_get($this->meta, 'next_payment_date');

        if ($storedDate) {
            return (string) $storedDate;
        }

        if ($this->type !== self::TYPE_INVESTMENT || ! preg_match('/Duration:\s*(\d+)\s*Days?/i', (string) $this->details, $matches)) {
            return null;
        }

        $startDate = $this->reviewed_at ?? $this->created_at;

        return $startDate?->copy()->addDays((int) $matches[1])->format('Y-m-d');
    }

    public function isInvestmentPaused(): bool
    {
        return (bool) data_get($this->meta, 'paused', false);
    }

    /** @return array<int, array{from: string, message: string, at: string}> */
    public function ticketMessages(): array
    {
        $messages = data_get($this->meta, 'ticket_messages', []);

        if (! is_array($messages)) {
            return [];
        }

        return array_values(array_filter($messages, static fn (mixed $message): bool => is_array($message)
            && is_string(data_get($message, 'from'))
            && is_string(data_get($message, 'message'))
            && is_string(data_get($message, 'at'))));
    }

    public function ticketReply(): ?string
    {
        $replies = array_filter(
            $this->ticketMessages(),
            static fn (array $message): bool => $message['from'] === 'admin',
        );
        $reply = end($replies);

        return $reply === false ? null : $reply['message'];
    }

    public function ticketStatusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Open',
            self::STATUS_ACCEPTED => 'Replied',
            self::STATUS_REJECTED => 'Closed',
            default => $this->statusLabel(),
        };
    }
}
