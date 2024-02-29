<?php

namespace Database\Seeders;

use App\Models\Sheet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SheetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sheet1 = new Sheet();
        $sheet1 -> title = "Droits d'enregistrement";
        $sheet1 -> description = "Introduction au droit";
        $sheet1 -> price = 11.99;
        $sheet1 -> member_price = 4.99;
        $sheet1 -> status = 1;
        $sheet1 -> paying = 1;
        $sheet1 -> file = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $sheet1 -> free = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $sheet1 -> image = env('APP_URL') . '/images/sheets/im4.jpg';
        $sheet1 -> chapter_id = 1;
        $sheet1 -> subject_id = 1;
        $sheet1 -> diploma_id = 1;
        $sheet1 ->save();

        $sheet2 = new Sheet();
        $sheet2 -> title = "Droits d'enregistrement";
        $sheet2 -> description = "Droits d'enregistrement";
        $sheet2 -> price = 11.99;
        $sheet2 -> member_price = 4.99;
        $sheet2 -> status = 1;
        $sheet2 -> paying = 1;
        $sheet2 -> file = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $sheet2 -> free = env('APP_URL') . '/pdf/sheets/sample.pdf';
        $sheet2 -> image = env('APP_URL') . '/images/sheets/im1.jpg';
        $sheet2 -> chapter_id = 1;
        $sheet2 -> subject_id = 1;
        $sheet2 -> diploma_id = 1;
        $sheet2 ->save();

    }
}
