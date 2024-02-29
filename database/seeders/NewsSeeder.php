<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\RecurringTheme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $news1 = new News();
        $news1 -> name = "Nouvelle Video";
        $news1 -> description = "Nouvelle Video";
        $news1 -> instagram = "instagram.com";
        $news1 -> facebook = "facebook.com";
        $news1 -> twitter = "twitter.com";
        $news1 -> tiktok = "tiktok.com";
        $news1 -> image = env('APP_URL') . '/images/news/im2.jpg';
        $news1 -> thumbnail = "https://parachutecarriere.com/wp-content/uploads/2016/02/bigstock-Graduation-mortar-on-top-of-bo-24055127Lowrez.jpg";
        $news1 -> type_media = "VIDEO";
        $news1 -> video_url =  "https://parachutecarriere.com/wp-content/uploads/2016/02/bigstock-Graduation-mortar-on-top-of-bo-24055127Lowrez.jpg";
        $news1 -> status = 1;
        $news1 -> position = 1;
        $news1 ->save();

        $news2 = new News();
        $news2 -> name = "Debat du jour";
        $news2 -> description = "Debat du jour";
        $news2 -> instagram = "instagram.com";
        $news2 -> facebook = "facebook.com";
        $news2 -> twitter = "twitter.com";
        $news2 -> tiktok = "tiktok.com";
        $news2 -> image = env('APP_URL') . '/images/news/im3.jpg';
        $news2 -> thumbnail = "https://parachutecarriere.com/wp-content/uploads/2016/02/bigstock-Graduation-mortar-on-top-of-bo-24055127Lowrez.jpg";
        $news2 -> type_media = "IMAGE";
        $news2 -> video_url =  "https://parachutecarriere.com/wp-content/uploads/2016/02/bigstock-Graduation-mortar-on-top-of-bo-24055127Lowrez.jpg";
        $news2 -> status = 1;
        $news2 -> position = 2;
        $news2 ->save();

        $news3 = new News();
        $news3 -> name = "Nouvelle Annee";
        $news3 -> description = "Nouvelle Annee";
        $news3 -> instagram = "instagram.com";
        $news3 -> facebook = "facebook.com";
        $news3 -> twitter = "twitter.com";
        $news3 -> tiktok = "tiktok.com";
        $news3 -> image = env('APP_URL') . '/images/news/im5.jpg';
        $news3 -> thumbnail = "https://parachutecarriere.com/wp-content/uploads/2016/02/bigstock-Graduation-mortar-on-top-of-bo-24055127Lowrez.jpg";
        $news3 -> type_media = "IMAGE";
        $news3 -> video_url =  "https://parachutecarriere.com/wp-content/uploads/2016/02/bigstock-Graduation-mortar-on-top-of-bo-24055127Lowrez.jpg";
        $news3 -> status = 1;
        $news3 -> position = 3;
        $news3 ->save();


    }
}
