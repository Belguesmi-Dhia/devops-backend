<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Subscription\SubscriptionResource;
use App\Repositories\SubscriptionRepository;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    private SubscriptionRepository $subscriptionRepository;

    public function __construct(SubscriptionRepository $subscriptionRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
        $this->middleware('role:student');
    }
    public function create(Request $request)
    {
        $this->validate($request, [
           // 'start_date' => 'required|date',
           // 'end_date' => 'required|date',
            //'user_id' => 'required|exists:users,id',
            //'diploma_id' => 'required|exists:diplomas,id',
           // 'payment_token' => 'required'
        ]);
        $subscription = $this->subscriptionRepository->create($request);
        return response()->json([
            'entity' => 'Subscription',
            'action' => 'create',
            'result' => 'success',
            'data' => (json_decode($subscription)),
        ], 200);
    }
    public function is_subscribed()
    {
        $subscription = $this->subscriptionRepository->is_subscribed();

        return response()->json([
            'entity' => 'Subscription',
            'action' => 'is_subscribed',
            'result' => 'success',
            'data' => ($subscription),
        ], 200);
    }

}
