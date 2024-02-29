<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subject1 = new Subject();
        $subject1->name = "UE1";
        $subject1->description = "Fondamentaux du droit";
        $subject1->diploma_id = 1;
        $subject1->save();

        $subject2 = new Subject();
        $subject2->name = "UE2";
        $subject2->description = "Droit des société";
        $subject2->diploma_id = 1;
        $subject2->save();

        $subject3 = new Subject();
        $subject3->name = "UE3";
        $subject3->description = "Droit Social";
        $subject3->diploma_id = 1;
        $subject3->save();

        $subject4 = new Subject();
        $subject4->name = "UE4";
        $subject4->description = "Droit Fiscal";
        $subject4->diploma_id = 1;
        $subject4->save();

        $subject5 = new Subject();
        $subject5->name = "UE5";
        $subject5->description = "Économie";
        $subject5->diploma_id = 1;
        $subject5->save();

        $subject6 = new Subject();
        $subject6->name = "UE6";
        $subject6->description = "Finance";
        $subject6->diploma_id = 1;
        $subject6->save();

        $subject7 = new Subject();
        $subject7->name = "UE7";
        $subject7->description = "Management";
        $subject7->diploma_id = 1;
        $subject7->save();

        $subject8 = new Subject();
        $subject8->name = "UE8";
        $subject8->description = "Système d’informations & Gestion";
        $subject8->diploma_id = 1;
        $subject8->save();

        $subject9 = new Subject();
        $subject9->name = "UE9";
        $subject9->description = "Comptabilité";
        $subject9->diploma_id = 1;
        $subject9->save();

        $subject10 = new Subject();
        $subject10->name = "UE10";
        $subject10->description = "Comptabilité approfondie";
        $subject10->diploma_id = 1;
        $subject10->save();

        $subject11 = new Subject();
        $subject11->name = "UE11";
        $subject11->description = "Contrôle de gestion";
        $subject11->diploma_id = 1;
        $subject11->save();

        $subject12 = new Subject();
        $subject12->name = "UE12";
        $subject12->description = "Anglais";
        $subject12->diploma_id = 1;
        $subject12->save();

        $subject13 = new Subject();
        $subject13->name = "UE1";
        $subject13->description = "Droit";
        $subject13->diploma_id = 2;
        $subject13->save();

        $subject14 = new Subject();
        $subject14->name = "UE2";
        $subject14->description = "Finance";
        $subject14->diploma_id = 2;
        $subject14->save();

        $subject15 = new Subject();
        $subject15->name = "UE3";
        $subject15->description = "Management et contrôle de gestion";
        $subject15->diploma_id = 2;
        $subject15->save();

        $subject16 = new Subject();
        $subject16->name = "UE4";
        $subject16->description = "Audit et Comptabilité";
        $subject16->diploma_id = 2;
        $subject16->save();

        $subject17 = new Subject();
        $subject17->name = "UE5";
        $subject17->description = "MSI";
        $subject17->diploma_id = 2;
        $subject17->save();

        $subject18 = new Subject();
        $subject18->name = "UE6";
        $subject18->description = "Anglais";
        $subject18->diploma_id = 2;
        $subject18->save();

        $subject19 = new Subject();
        $subject19->name = "UE1";
        $subject19->description = "Déontologie";
        $subject19->diploma_id = 3;
        $subject19->save();

        $subject20 = new Subject();
        $subject20->name = "UE2";
        $subject20->description = "Révision";
        $subject20->diploma_id = 3;
        $subject20->save();
    }
}
