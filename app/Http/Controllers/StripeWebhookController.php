<?php

namespace App\Http\Controllers;

use App\Models\SheetUser;
use App\Models\StripeWebhookEvent;
use App\Models\Subscription;
use App\Models\SubscriptionStripe;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        // Retrieve the webhook secret from the .env file
        $stripeWebhookSecret = env('STRIPE_WEBHOOK_SECRET');
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        // You can also hardcode the secret here if you prefer
        // $stripeWebhookSecret = 'your_webhook_secret';

        $payload = $request->getContent();
        $sigHeader = $request->header('stripe-signature');

        try {
            // Verify the webhook signature
            Webhook::constructEvent($payload, $sigHeader, $stripeWebhookSecret);
        } catch (SignatureVerificationException $e) {
            return response('Webhook signature verification failed', 400);
        }

        // Handle specific Stripe events
        $event = json_decode($payload, true);
        $customerMetadata = [];
        switch ($event['type']) {
            case 'payment_intent.succeeded':
                // Handle successful payment
                $paymentIntent = $event['data']['object'];
                $amount = $paymentIntent['amount'] / 100; // Convert amount back to the original value
                if (isset($event['data']['object']['customer']) && $event['data']['object']['customer'] != null) {
                    // Handle subscription payment
                    $today = now();
                    $formattedDate = $today->format('Y-m-d');
                    $subscription = Subscription::where('customer_id', $event['data']['object']['customer'])
                        ->where('start_date', '<=', $formattedDate)
                        ->where('end_date', '>=', $formattedDate)
                        ->first();
                    var_dump($subscription);
                    if ($subscription) {
                        $subscription->status = 'SUCCESS';
                        $subscription->save();
                    }

                } elseif (isset($event['data']['object']['metadata']['payment_type']) && $event['data']['object']['metadata']['payment_type'] === 'sheet') {
                    // Handle sheet purchase
                    $sheetUser = new SheetUser();
                    $sheetUser->user_id = $event['data']['object']['metadata']['user_id'];
                    $sheetUser->sheet_id = $event['data']['object']['metadata']['sheet_id'];
                    $sheetUser->payment_token = null;
                    $sheetUser->amount = $amount;
                    $sheetUser->save();
                }
                break;
            case 'payment_intent.payment_failed':
                // Handle payment failure
                $paymentIntent = $event['data']['object'];
                // Add your logic here
                break;
            // Add more cases for other Stripe events as needed
        }
        StripeWebhookEvent::create([
            'event_id' => $event['id'],
            'event_type' => $event['type'],
            'data' => json_encode($event),
        ]);
        return response('Webhook handled', 200);
    }
}
