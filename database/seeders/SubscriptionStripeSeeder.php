<?php

namespace Database\Seeders;

use App\Models\SubscriptionStripe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionStripeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $SubscriptionStripe1 = new SubscriptionStripe();
        $SubscriptionStripe1->name = "la best";
        $SubscriptionStripe1->description  = "moins d'un kebab par mois,pour réussir son année...";
        $SubscriptionStripe1->duration  = 12;
        $SubscriptionStripe1->monthly_amount = 5.99;
        $SubscriptionStripe1->yearly_amount = 71.88;
        $SubscriptionStripe1->price_id = "price_1NuchkLj3oWPxWxOC8YgL9fb";
        $SubscriptionStripe1->percentage = 45;
        $SubscriptionStripe1->save();

        $SubscriptionStripe2 = new SubscriptionStripe();
        $SubscriptionStripe2->name = "Le sauveur de trimestre";
        $SubscriptionStripe2->description  = "3 mois de bonheur, à renouveler tous les 3 mois. au pire prend l'offre 12 mois c'est plus rentable...";
        $SubscriptionStripe2->duration  = 3;
        $SubscriptionStripe2->monthly_amount = 7.99;
        $SubscriptionStripe2->yearly_amount = 95.88;
        $SubscriptionStripe2->price_id = "price_1NuchFLj3oWPxWxOOZ2LE5tj";
        $SubscriptionStripe2->percentage = 54;
        $SubscriptionStripe2->save();

        $SubscriptionStripe3 = new SubscriptionStripe();
        $SubscriptionStripe3->name = "l'offre prudente";
        $SubscriptionStripe3->description  = "Pour ceux qui veulent tester avant...,  l'offre 12 mois est mieux hein..";
        $SubscriptionStripe3->duration  = 1;
        $SubscriptionStripe3->monthly_amount = 12.99;
        $SubscriptionStripe3->yearly_amount = 155.88;
        $SubscriptionStripe3->price_id = "price_1NuX4cLj3oWPxWxOoHRatipG";
        $SubscriptionStripe3->percentage = null;
        $SubscriptionStripe3->save();

    }
}
