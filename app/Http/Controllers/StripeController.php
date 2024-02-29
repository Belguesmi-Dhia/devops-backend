<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionStripe;
use http\Client\Curl\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Customer;

class StripeController extends Controller
{
    public function findOrCreateCustomer(Request $request)
    {
        // Initialize Stripe with your secret key
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // Get the email from the request (you might adjust this based on your input)
        $user = Auth::user();
        $email = $user->email;
        $customer = [];
        // Try to retrieve the customer by email
        try {
            $customerList = Customer::all(['email' => $email]);
            if (!empty($customerList->data)) {
                $customer = $customerList->data[0];
            }
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle any Stripe API errors here
            return response()->json(['error' => $e->getMessage()], 500);
        }

        // If the customer doesn't exist, create a new one
        if (empty($customer)) {
            try {
                $customer = Customer::create([
                    'email' => $email,
                    // Other customer data if needed...
                ]);
            } catch (\Stripe\Exception\ApiErrorException $e) {
                // Handle any Stripe API errors here
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        return response()->json(['customer' => $customer]);
    }

    public function getSubscriptionStripe()
    {
        try {
            $SubscriptionStripe = SubscriptionStripe::all();
            return response()->json([
                'entity' => 'SubscriptionStripe',
                'action' => 'create',
                'result' => 'success',
                'data' => $SubscriptionStripe,
            ], 200);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle any Stripe API errors here
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getSubscriptionStripeById($id)
    {
        try {
            $SubscriptionStripe = SubscriptionStripe::find($id);
            return response()->json([
                'entity' => 'SubscriptionStripe',
                'action' => 'create',
                'result' => 'success',
                'data' => $SubscriptionStripe,
            ], 200);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle any Stripe API errors here
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
