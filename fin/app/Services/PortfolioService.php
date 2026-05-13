<?php

namespace App\Services;

use App\Models\Holding;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class PortfolioService
{
    public function forUser(User $user)
    {
        return $user->holdings()->with('user')->get();
    }

    public function summary(User $user)
    {
        $holdings = $this->forUser($user);

        $totalValue = $holdings->sum('market_value');
        $totalCost = $holdings->sum('cost_basis');
        $totalGain = $totalValue - $totalCost;
        $gainPercent = $totalCost ? ($totalGain / $totalCost) * 100 : 0;

        return [
            'holdings' => $holdings,
            'total_value' => $totalValue,
            'total_cost' => $totalCost,
            'total_gain' => $totalGain,
            'gain_percent' => $gainPercent,
            'holding_count' => $holdings->count(),
        ];
    }
}
