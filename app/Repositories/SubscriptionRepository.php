<?php

namespace App\Repositories;



use App\Models\Subscription;
use App\Models\SubscriptionStripe;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class SubscriptionRepository
{
    public function create($request)
    {

        try {
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
            $customer_id = $request->customer;
            $price_id = $request->priceId;

            $user = User::find(Auth::user()->id);
            $subscription_stripe = SubscriptionStripe::where('price_id',$price_id)->first();
            $today = now();
            $formattedDate = $today->format('Y-m-d');
            $formattedDateEnd = $today->addMonths($subscription_stripe->duration)->format('Y-m-d');
            $stripe->checkout->sessions->create([
                'success_url' => 'https://example.com/success',
                'line_items' => [
                    [
                        'price' => $price_id,
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'subscription',
                'metadata' => [
                    'payment_type' => 'subscription',
                    'start_date' => $formattedDate,
                    'end_date' => $formattedDateEnd,
                    'diploma_id' => $user->diploma_id,
                    'user_id' => Auth::user()->id,
                ],
            ]);

            $subscription = $stripe->subscriptions->create([
                'customer' => $customer_id,
                'items' => [[
                    'price' => $price_id,
                ]],
                'payment_behavior' => 'default_incomplete',
                'payment_settings' => ['save_default_payment_method' => 'on_subscription'],
                'metadata' => [
                    'payment_type' => 'subscription',
                    'start_date' =>  $formattedDate,
                    'end_date' => $formattedDateEnd,
                    'diploma_id' => $user->diploma_id,
                    'user_id' => Auth::user()->id,
                ],
                'expand' => ['latest_invoice.payment_intent']
            ]);
            $subsExist = Subscription::where('customer_id', $customer_id)
                ->where('start_date', '<=', $formattedDate)
                ->where('end_date', '>=', $formattedDate)
                ->first();
            if (!$subsExist) {
                $subs = new Subscription();
                $subs->price_id = $price_id;
                $subs->customer_id = $customer_id;
                $subs->start_date = $formattedDate;
                $subs->end_date = $formattedDateEnd;
                $subs->user_id = $user->id;
                $subs->diploma_id = $user->diploma_id;
                $subs->amount = $subscription_stripe->yearly_amount;
                $subs->save();
            }
            return json_encode([
                'subscriptionId' => $subscription->id,
                'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret,
            ]);

        } catch (\Stripe\Exception\CardException $e) {
            // Handle card errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\RateLimitException $e) {
            // Handle rate limit errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            // Handle invalid request errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\AuthenticationException $e) {
            // Handle authentication errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\ApiConnectionException $e) {
            // Handle API connection errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle other Stripe API errors here
            return $e->getMessage();
        }
    }
    public function is_subscribed ()
    {
        $userId = Auth::user()->id;
        $today = Carbon::today();
        $is_subscribed = false ;
        $subscription_stripe = false;
        $subscription = Subscription::where('user_id', $userId)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where('status','SUCCESS')
            ->first();
        if($subscription){
            $subscription_stripe = SubscriptionStripe::where('price_id',$subscription->price_id)->first();

            $is_subscribed = true;
        }
        return ["is_subscribed" => $is_subscribed ,"subscription" => $subscription,"subscription_stripe" => $subscription_stripe ];
    }
}
