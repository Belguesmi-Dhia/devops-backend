<?php

namespace Database\Seeders;

use App\Models\RecurringTheme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecurringThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $theme1 = new RecurringTheme();
        $theme1 -> chapter_id = 1;
        $theme1 -> title = "UE 1 - Introduction au droit";
        $theme1 -> percent = "90";
        $theme1 ->save();

        $theme2 = new RecurringTheme();
        $theme2 -> chapter_id = 2;
        $theme2 -> title = "UE 2 - Droit des sociétés";
        $theme2 -> percent = "70";
        $theme2 ->save();

        $theme3 = new RecurringTheme();
        $theme3 -> chapter_id = 1;
        $theme3 -> title = "UE 1 - Introduction au droit";
        $theme3 -> percent = "70";
        $theme3 ->save();

        $theme4 = new RecurringTheme();
        $theme4 -> chapter_id = 1;
        $theme4 -> title = "UE 1 - Introduction au droit";
        $theme4 -> percent = "70";
        $theme4 ->save();

        $theme5 = new RecurringTheme();
        $theme5 -> chapter_id = 1;
        $theme5 -> title = "UE 1 - Introduction au droit";
        $theme5 -> percent = "70";
        $theme5 ->save();

        $theme6 = new RecurringTheme();
        $theme6 -> chapter_id = 2;
        $theme6 -> title = "UE 2 - Droit des sociétés";
        $theme6 -> percent = "70";
        $theme6 ->save();

        $theme7 = new RecurringTheme();
        $theme7 -> chapter_id = 2;
        $theme7 -> title = "UE 2 - Droit des sociétésS";
        $theme7 -> percent = "70";
        $theme7 ->save();

        $theme8 = new RecurringTheme();
        $theme8 -> chapter_id = 2;
        $theme8 -> title = "UE 2 - Droit des sociétés";
        $theme8 -> percent = "70";
        $theme8 ->save();

        $theme9 = new RecurringTheme();
        $theme9 -> chapter_id = 2;
        $theme9 -> title = "UE 2 - Droit des sociétés";
        $theme9 -> percent = "70";
        $theme9 ->save();

        $theme10 = new RecurringTheme();
        $theme10 -> chapter_id = 2;
        $theme10 -> title = "UE 2 - Droit des sociétés";
        $theme10 -> percent = "70";
        $theme10 ->save();
    }
}
