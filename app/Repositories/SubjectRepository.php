<?php

namespace App\Repositories;


use App\Models\Diploma;
use App\Models\News;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class SubjectRepository
{
    public function getAllSubjects($request)
    {
        $filter = $request->has('filter') ? $request->filter : "";
        $userId = $request->input('user_id'); // Assuming the input parameter is 'user_id'

        $subjects = Subject::with(['chapters.qcms.users', 'chapters.flash_cards.users'])->where(function ($q) use ($filter, $request) {
            $q->where('name', 'LIKE', '%' . $filter . '%');
            if ($request->has('subject_id')) {
                $q->where('id', $request->subject_id);
            }
        })->get();

        foreach ($subjects as $subject) {
            $chapterPercentage =0;
            foreach ($subject->chapters as $chapter) {
                $answeredQCMs = 0;
                $answeredFlashcards = 0;
                $totalQCMs = $chapter->qcms->count();
                $totalFlashcards = $chapter->flash_cards->count();

                foreach ($chapter->qcms as $qcm) {
                    if ($qcm->users->contains('id', $userId)) {
                        $answeredQCMs++;
                    }
                }

                foreach ($chapter->flash_cards as $flashcard) {
                    if ($flashcard->users->contains('id', $userId)) {
                        $answeredFlashcards++;
                    }
                }

                $answeredItems = $answeredQCMs + $answeredFlashcards;
                $totalItems = $totalQCMs + $totalFlashcards;
                $percentage = ($totalItems > 0) ? ($answeredItems / $totalItems) * 100 : 0;
                $chapterPercentage += $percentage;
            }
            $percentageTotal = ($subject->chapters->count() > 0) ? ($chapterPercentage / $subject->chapters->count()) : 0;
            $subject->percentege = $percentageTotal;
        }

        return $subjects;




    }
    public function getAll($request)
    {
        $pg = false;
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $filter = $request->has('filter') ? $request->filter : "";
        $subjects = new Collection();
        $subjects = Subject::where(function ($q) use ($filter,$request) {
            $q->where('name', 'LIKE', '%' . $filter . '%');
            if($request->has('diploma_id')){
                $q->where('diploma_id', $request->diploma_id);
            }
        });
        if ($pg) {
            $subjects = $subjects->paginate($per_page);
        } else {
            $subjects = $subjects->get();
        }
        return $subjects;

    }
}
