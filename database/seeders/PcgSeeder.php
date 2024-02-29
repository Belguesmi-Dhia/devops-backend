<?php

namespace Database\Seeders;

use App\Models\Pcg;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PcgSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pcg = new Pcg();
        $pcg->classe = "CLASSE 1";
        $pcg->title = json_encode(["101"=>"Capital","102" => "Fonds fiduciaires"]);
        $pcg->save();

        $pcg2 = new Pcg();
        $pcg2->classe = "CLASSE 2";
        $pcg2->title = json_encode(["101"=>"Capital","102" => "Fonds fiduciaires"]);
        $pcg2->save();
    }
}
