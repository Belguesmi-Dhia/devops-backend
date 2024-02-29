<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\Cache;

class ApiRateLimitMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();
        $today = Carbon::today();
        $subscription = Subscription::where('user_id', $user->id)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where('status', 'SUCCESS')
            ->first();
        if(!$subscription) {
            if ($user) {
                $key = 'api_rate_limit:' . $user->id;

                if (!Cache::has($key)) {
                    Cache::put($key, true, now()->addDay()); // Set a cache entry that expires in one day
                } else {
                    return response()->json(['message' => 'API rate limit exceeded.'], 429); // Return a rate limit exceeded response
                }
            }
        }
        return $next($request);
    }
}

