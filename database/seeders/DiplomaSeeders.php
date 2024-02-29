<?php

namespace Database\Seeders;

use App\Models\Diploma;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiplomaSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $diploma = new Diploma();
        $diploma->name = "DCG";
        $diploma->save();

        $diploma2 = new Diploma();
        $diploma2->name = "DSCG";
        $diploma2->save();

        $diploma3 = new Diploma();
        $diploma3->name = "DEC";
        $diploma3->save();
    }
}
