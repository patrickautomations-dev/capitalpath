<?php

namespace App\Models;

use Database\Factories\CopyTraderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CopyTrader extends Model
{
    /** @use HasFactory<CopyTraderFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'handle',
        'image',
        'return_rate',
        'accuracy',
        'followers',
        'copiers',
        'trading_style',
        'markets',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'bool',
        'followers' => 'int',
        'copiers' => 'int',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return array<string, mixed>
     */
    public function toTraderArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'handle' => $this->handle ?: '@'.str_replace(' ', '', (string) $this->name),
            'image' => $this->image,
            'return_rate' => $this->return_rate,
            'followers' => number_format($this->followers),
            'copiers' => number_format($this->copiers),
            'accuracy' => $this->accuracy,
            'trading_style' => $this->trading_style,
            'markets' => $this->markets,
        ];
    }
}
