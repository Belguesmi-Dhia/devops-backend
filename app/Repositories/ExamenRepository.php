<?php

namespace App\Repositories;


use App\Models\Examen;
use App\Models\ExamenQuestion;
use App\Models\Flashcard;
use App\Models\FlashcardUser;
use App\Models\Qcm;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class ExamenRepository
{
    public function getAllExamenss($request)
    {
        $orderBy = 'created_at';
        $orderByType = "DESC";
        $pg = false;
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $filter = $request->has('filter') ? $request->filter : "";
        if ($request->has('orderBy') && $request->orderBy != null) {
            $orderBy = $request->orderBy;
        }
        if ($request->has('orderByType') && $request->orderByType != null) {
            $orderByType = $request->orderByType;
        }
        $examens = new Collection();
        $examens = Examen::all()->orderBy($orderBy, $orderByType);
        if ($pg) {
            $examens = $examens->paginate($per_page);
        } else {
            $examens = $examens->get();
        }
        return $examens;

    }

    public function getExamenById($FlashcardsId)
    {
        return Examen::findOrFail($FlashcardsId);
    }


    public function createtExamen($request)
    {
            $examen = new Examen();
            DB::transaction(function () use ($request, $examen) {
                $examen->subject_id = $request->subject_id;
                $examen->user_id = $request->user_id;
                $examen->time = $request->time;
                $examen->save();
                $i = 1;
                // Create 5 random examen_questions from qcms table
                $qcms = Qcm::where('subject_id', $request->subject_id)->inRandomOrder()->limit(5)->get();
                foreach ($qcms as $qcm) {
                    $examenQuestion = new ExamenQuestion();
                    $examenQuestion->examen_id = $examen->id;
                    $examenQuestion->question = $qcm->question;
                    $correctAnswer = $qcm->answerqcms()->where('correct', true)->first();
                    $examenQuestion->correct_answer = $correctAnswer->answer;
                    $examenQuestion->position = $i;
                    $i++;
                    $examenQuestion->save();
                }
                // Create 5 random examen_questions from flashcards table
                $flashcards = Flashcard::where('subject_id', $request->subject_id)->inRandomOrder()->limit(5)->get();
                foreach ($flashcards as $flashcard) {
                    $examenQuestion = new ExamenQuestion();
                    $examenQuestion->examen_id = $examen->id;
                    $examenQuestion->question = $flashcard->question;
                    $examenQuestion->correct_answer = $flashcard->answer;
                    $examenQuestion->position = $i;
                    $i++;
                    $examenQuestion->save();
                }
            });

        return $examen;
    }

    public function createReponse($request)
    {
        try {
            $examenQuestion = ExamenQuestion::find($request->examen_questions_id);
            DB::transaction(function () use ($request, $examenQuestion) {
                $examenQuestion->answer = $request->answer;
                $examenQuestion->save();
            });
            // Transaction was successful
            $message = "Transaction completed successfully!";
        } catch (QueryException $e) {
            // Exception thrown due to a database error
            $message = "Database error occurred: " . $e->getMessage();
        } catch (\Exception $e) {
            // Other exceptions thrown within the transaction
            $message = $e->getMessage();
        }
        return $message;
    }
    public function createExamenReponses($request)
    {
        $examen = Examen::find($request->examen_id);
        foreach ($request->reponses as $reponse) {
            $examenQuestion = ExamenQuestion::find($reponse['examen_questions_id']);
            DB::transaction(function () use ($reponse, $examenQuestion) {
                $examenQuestion->answer = $reponse['answer'];
                $examenQuestion->save();
            });
        }
        return $examen;
    }
    public function get($id)
    {
        $examen = Examen::find($id);
        return $examen;
    }
}
