<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Holding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'symbol', 'name', 'quantity', 'avg_buy_price'
    ];

    protected $casts = [
        'quantity' => 'decimal:6',
        'avg_buy_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getCurrentPriceAttribute(): float
    {
        return Cache::remember("quote.{$this->symbol}", 30, function () {
            return $this->fetchQuote();
        });
    }

    public function getMarketValueAttribute(): float
    {
        return $this->quantity * $this->current_price;
    }

    public function getCostBasisAttribute(): float
    {
        return $this->quantity * $this->avg_buy_price;
    }

    public function getGainAttribute(): float
    {
        return $this->market_value - $this->cost_basis;
    }

    public function getGainPercentAttribute(): float
    {
        return $this->cost_basis ? ($this->gain / $this->cost_basis) * 100 : 0;
    }

    private function fetchQuote(): float
    {
        $key = config('services.finnhub.key');
        $url = "https://finnhub.io/api/v1/quote?symbol={$this->symbol}&token={$key}";

        try {
            $response = Http::timeout(5)->get($url);
            if ($response->successful()) {
                $data = $response->json();
                return $data['c'] ?? 0.0;
            }
        } catch (\Exception $e) {
            \Log::warning("Failed to fetch quote for {$this->symbol}", ['error' => $e->getMessage()]);
        }

        return 0.0;
    }
}
