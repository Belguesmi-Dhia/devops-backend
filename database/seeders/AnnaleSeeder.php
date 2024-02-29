<?php

namespace Database\Seeders;

use App\Models\Annale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $annale = new Annale();
        $annale->title = "UE1";
        $annale->year = "2021";
        $annale->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale->corrected =env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale->save();

        $annale2 = new Annale();
        $annale2->title = "UE1";
        $annale2->year = "2022";
        $annale2->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale2->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale2->save();

        $annale3 = new Annale();
        $annale3->title = "UE1";
        $annale3->year = "2023";
        $annale3->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale3->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale3->save();

        $annale4 = new Annale();
        $annale4->title = "UE2";
        $annale4->year = "2022";
        $annale4->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale4->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale4->save();

        $annale5 = new Annale();
        $annale5->title = "UE2";
        $annale5->year = "2023";
        $annale5->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale5->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale5->save();

        $annale6 = new Annale();
        $annale6->title = "UE3";
        $annale6->year = "2020";
        $annale6->subject =env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale6->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale6->save();

        $annale7 = new Annale();
        $annale7->title = "UE3";
        $annale7->year = "2021";
        $annale7->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale7->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale7->save();

        $annale8 = new Annale();
        $annale8->title = "UE3";
        $annale8->year = "2022";
        $annale8->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale8->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale8->save();

        $annale9 = new Annale();
        $annale9->title = "UE3";
        $annale9->year = "2023";
        $annale9->subject = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale9->corrected = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $annale9->save();
    }
}
