<?php

namespace Database\Seeders;

use App\Models\Answerqcm;
use App\Models\Chapter;
use App\Models\Qcm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $qcm1 = new Qcm();
        $qcm1->title = "Le plus grand océan sur Terre";
        $qcm1->question = "Quel est le plus grand océan sur Terre?";
        $qcm1->position = 1;
        $qcm1->chapter_id = 1;
        $qcm1->time = 60;
        $qcm1->level = 'EASY';
        $qcm1->status = 'ACTIVE';
        $qcm1->category = 'DEATH';
        $qcm1->score = 10;
        $qcm1->diploma_id = 1;
        $qcm1->subject_id = 1;
        $qcm1->pay = 1;
        $qcm1->descriptions = "Sélectionnez le bon océan parmi les options proposées.";
        $qcm1->save();
        $j=1;
        $x=1;
        for ($i = 5 ; $i<=8 ; $i++) {
            $answerqcm = new Answerqcm();
            $answerqcm->answer = $i;
            $answerqcm->correct = $j;
            $answerqcm->position = $x;
            $answerqcm->qcm_id = $qcm1->id;
            $answerqcm->save();
            $j=0;
            $x++;
        }

        $qcm2 = new Qcm();
        $qcm2->title = "Auteur de Les Misérables";
        $qcm2->question = "Qui est l'auteur de Les Misérables?";
        $qcm2->position = 1;
        $qcm2->chapter_id = 1;
        $qcm2->time = 0;
        $qcm2->level = 'MEDIUM';
        $qcm2->status = 'ACTIVE';
        $qcm2->category = 'STANDARD';
        $qcm2->score = 0;
        $qcm2->diploma_id = 1;
        $qcm2->subject_id = 1;
        $qcm2->pay = 1;
        $qcm2->descriptions = "Identifiez l'auteur célèbre de l'œuvre littéraire Les Misérables";
        $qcm2->save();
            $answerqcm = new Answerqcm();
            $answerqcm->answer = "Victor Hugo";
            $answerqcm->correct = 1;
            $answerqcm->position = 1;
            $answerqcm->qcm_id = $qcm2->id;
            $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Alexandre Dumas";
        $answerqcm->correct = 0;
        $answerqcm->position = 2;
        $answerqcm->qcm_id = $qcm2->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Gustave Flaubert";
        $answerqcm->correct = 0;
        $answerqcm->position = 3;
        $answerqcm->qcm_id = $qcm2->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Émile Zola";
        $answerqcm->correct = 0;
        $answerqcm->position = 4;
        $answerqcm->qcm_id = $qcm2->id;
        $answerqcm->save();

        $qcm3 = new Qcm();
        $qcm3->title = "Nombre de continents sur Terre";
        $qcm3->question = "Combien de continents y a-t-il sur la Terre?";
        $qcm3->position = 2;
        $qcm3->chapter_id = 1;
        $qcm3->time = 0;
        $qcm3->level = 'EASY';
        $qcm3->status = 'ACTIVE';
        $qcm3->category = 'STANDARD';
        $qcm3->score = 0;
        $qcm3->diploma_id = 1;
        $qcm3->subject_id = 1;
        $qcm3->pay = 1;
        $qcm3->descriptions = "Choisissez le nombre de continents qui existent sur la Terre.";
        $qcm3->save();
        $answerqcm = new Answerqcm();
        $answerqcm->answer = "5";
        $answerqcm->correct = 0;
        $answerqcm->position = 1;

        $answerqcm->qcm_id = $qcm3->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "6";
        $answerqcm->correct = 0;
        $answerqcm->position = 2;

        $answerqcm->qcm_id = $qcm3->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "7";
        $answerqcm->correct = 1;
        $answerqcm->position = 3;

        $answerqcm->qcm_id = $qcm3->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "8";
        $answerqcm->correct = 0;
        $answerqcm->position = 4;

        $answerqcm->qcm_id = $qcm3->id;
        $answerqcm->save();

        $qcm4 = new Qcm();
        $qcm4->title = " Principal constituant de l'atmosphère terrestre";
        $qcm4->question = "Quel élément chimique est le principal constituant de l'atmosphère terrestre?";
        $qcm4->position = 1;
        $qcm4->chapter_id = 1;
        $qcm4->time = 0;
        $qcm4->level = 'MEDIUM';
        $qcm4->status = 'DISABLED';
        $qcm4->category = 'HAZARD';
        $qcm4->score = 0;
        $qcm4->diploma_id = 1;
        $qcm4->subject_id = 1;
        $qcm4->pay = 1;
        $qcm4->descriptions = " Identifiez l'élément chimique principal qui compose l'atmosphère terrestre.";
        $qcm4->save();
        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Oxygène";
        $answerqcm->correct = 0;
        $answerqcm->position = 1;

        $answerqcm->qcm_id = $qcm4->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Azote";
        $answerqcm->correct = 1;
        $answerqcm->position = 2;

        $answerqcm->qcm_id = $qcm4->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Argon";
        $answerqcm->correct = 0;
        $answerqcm->position = 3;

        $answerqcm->qcm_id = $qcm4->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Dioxyde de carbone";
        $answerqcm->correct = 0;
        $answerqcm->position = 4;

        $answerqcm->qcm_id = $qcm4->id;
        $answerqcm->save();

        $qcm5 = new Qcm();
        $qcm5->title = "Pays connu pour la Grande Muraille";
        $qcm5->question = " Quel pays est connu pour la Grande Muraille?";
        $qcm5->position = 2;
        $qcm5->chapter_id = 1;
        $qcm5->time = 60;
        $qcm5->level = 'MEDIUM';
        $qcm5->status = 'ACTIVE';
        $qcm5->category = 'DEATH';
        $qcm5->score = 15;
        $qcm5->diploma_id = 1;
        $qcm5->subject_id = 1;
        $qcm5->pay = 1;
        $qcm5->descriptions = "Trouvez le pays associé à l'emblématique Grande Muraille.";
        $qcm5->save();
        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Chine";
        $answerqcm->correct = 1;
        $answerqcm->position = 1;

        $answerqcm->qcm_id = $qcm5->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Inde";
        $answerqcm->correct = 0;
        $answerqcm->position = 2;

        $answerqcm->qcm_id = $qcm5->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Japon";
        $answerqcm->correct = 0;
        $answerqcm->position = 3;

        $answerqcm->qcm_id = $qcm5->id;
        $answerqcm->save();
        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Égypte";
        $answerqcm->correct = 0;
        $answerqcm->position = 4;

        $answerqcm->qcm_id = $qcm5->id;
        $answerqcm->save();


        $qcm6 = new Qcm();
        $qcm6->title = "Fondateur d'Amazon";
        $qcm6->question = "Qui est le fondateur d'Amazon?";
        $qcm6->position = 3;
        $qcm6->chapter_id = 1;
        $qcm6->time = 0;
        $qcm6->level = 'EASY';
        $qcm6->status = 'ACTIVE';
        $qcm6->category = 'STANDARD';
        $qcm6->score = 0;
        $qcm6->diploma_id = 1;
        $qcm6->subject_id = 1;
        $qcm6->pay = 0;
        $qcm6->descriptions = "Identifiez la personne qui a fondé la célèbre entreprise Amazon.";
        $qcm6->save();
        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Jeff Bezos";
        $answerqcm->correct = 1;
        $answerqcm->position = 1;

        $answerqcm->qcm_id = $qcm6->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Elon Musk";
        $answerqcm->correct = 0;
        $answerqcm->position = 2;

        $answerqcm->qcm_id = $qcm6->id;
        $answerqcm->save();

        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Mark Zuckerberg";
        $answerqcm->correct = 0;
        $answerqcm->position = 3;

        $answerqcm->qcm_id = $qcm6->id;
        $answerqcm->save();
        $answerqcm = new Answerqcm();
        $answerqcm->answer = "Bill Gates";
        $answerqcm->correct = 0;
        $answerqcm->position = 4;

        $answerqcm->qcm_id = $qcm6->id;
        $answerqcm->save();
    }
}
