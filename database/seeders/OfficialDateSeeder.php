<?php

namespace Database\Seeders;

use App\Models\OfficialDate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OfficialDateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $date = new OfficialDate();
        $date ->number = "UE1";
        $date ->title = "Fondamentaux du droit";
        $date ->date = "Mardi 23 mai 2023";
        $date ->hour = "9 h 30 - 12 h 30";
        $date->save();


        $date2= new OfficialDate();
        $date2->number = "UE2";
        $date2->title = "Les principaux types de sociétés";
        $date2->date = "jeudi 25 mai 2023";
        $date2->hour = "11 h 30 - 13 h 30";
        $date2->save();


        $date3= new OfficialDate();
        $date3->number = "UE3";
        $date3->title = "Prévention et traitement des difficultés";
        $date3->date = "lundi 22 mai 2023";
        $date3->hour = "8 h 30 - 10 h 30";
        $date3->save();


        $date4= new OfficialDate();
        $date4->number = "UE4";
        $date4->title = "Fondamentaux du droit";
        $date4->date = "Mardi 23 mai 2023";
        $date4->hour = "9 h 30 - 12 h 30";
        $date4->save();


        $date5 = new OfficialDate();
        $date5 ->number = "UE6";
        $date5 ->title = "Introduction droit fiscal";
        $date5 ->date = "vendredi 26 mai 2023";
        $date5 ->hour = "12 h 30 - 15 h 30";
        $date5->save();


        $date6 = new OfficialDate();
        $date6 ->number = "UE7";
        $date6 ->title = "Contrôle fiscal";
        $date6 ->date = "Mardi 23 juin 2023";
        $date6 ->hour = "10 h 00 - 15 h 00";
        $date6->save();
    }
}
