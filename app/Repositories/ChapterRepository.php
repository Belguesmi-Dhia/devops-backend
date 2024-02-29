<?php

namespace App\Repositories;


use App\Models\Chapter;
use App\Models\Diploma;
use App\Models\News;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class ChapterRepository
{
    public function getAllChapters($request)
    {
        $filter = $request->has('filter') ? $request->filter : "";
        $userId = $request->input('user_id'); // Assuming the input parameter is 'user_id'

        $chapters = Chapter::with(['qcms.users' => function ($query) use ($userId) {
            $query->where('users.id', $userId);
        }])->with(['flash_cards.users' => function ($query) use ($userId) {
            $query->where('users.id', $userId);
        }])->where(function ($q) use ($filter, $request) {
            $q->where('name', 'LIKE', '%' . $filter . '%');
            if ($request->has('subject_id')) {
                $q->where('subject_id', $request->subject_id);
            }
        })->get();

        foreach ($chapters as $chapter) {
            $totalQcm = $chapter->qcms->count() ;
            $totalFlashcard = $chapter->flash_cards->count();
            $answeredQcm = 0;
            $answeredFlashcard = 0;

            foreach ($chapter->qcms as $qcm) {
                if ($qcm->users->isNotEmpty()) {
                    $answeredQcm++;
                }
            }

            foreach ($chapter->flash_cards as $flashcard) {
                if ($flashcard->users->isNotEmpty()) {
                    $answeredFlashcard++;
                }
            }
            $percentageQcm = ($totalQcm > 0) ? ($answeredQcm / $totalQcm) * 100 : 0;
            $percentageFlachcard = ($totalFlashcard > 0) ? ($answeredFlashcard / $totalFlashcard) * 100 : 0;
            $chapter->qcmPercentage = $percentageQcm;
            $chapter->flashCardPercentage = $percentageFlachcard;
            $chapter->percentage = ($totalFlashcard > 0 || $totalQcm > 0) ? ($percentageQcm + $percentageFlachcard)/2 : 0;
        }

        return $chapters;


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
        $subjects = Chapter::where(function ($q) use ($filter,$request) {
            $q->where('name', 'LIKE', '%' . $filter . '%');
            if($request->has('subject_id')) {
                $q->where('subject_id', $request->subject_id);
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
