<?php

namespace App\Repositories;


use App\Models\Answerqcm;
use App\Models\Flashcard;
use App\Models\Qcm;
use App\Models\QcmUser;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class QcmRepository
{
    public function getAllQcm($request)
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
        $Qcm = new Collection();
        $Qcm = Qcm::where(function ($q) use ($filter, $request) {
            if ($request->filter) {
                $q->where('title', 'LIKE', '%' . $filter . '%');
            }
            if ($request->chapter_id) {
                $q->where('chapter_id', $request->chapter_id);
            }
            if ($request->diploma_id) {
                $q->where('diploma_id', $request->diploma_id);
            }
            if ($request->subject_id) {
                $q->where('subject_id', $request->subject_id);
            }
            if ($request->status) {
                $q->where('status', $request->status);
            }
            if ($request->category) {
                $q->where('category', $request->category);
            }
            if ($request->pay == "1") {
                $q->where('pay', 1);
            }
            if ($request->pay == "0") {
                $q->where('pay', 0);
            }
        })->orderBy($orderBy, $orderByType);
        if ($pg) {
            $Qcm = $Qcm->paginate($per_page);
        } else {
            $Qcm = $Qcm->get();
        }
        return $Qcm;
    }

    public function getQcmById($QcmId)
    {
        return Qcm::findOrFail($QcmId);
    }

    public function deleteQcm($QcmId)
    {
        DB::transaction(function () use ($QcmId) {
            Qcm::destroy($QcmId);
        });
    }

    public function createQcm($request)
    {
        try {
            $positionExist = Qcm::where('chapter_id', $request->chapter_id)->where('category', $request->category)
                ->where('position', $request->position)->first();
            DB::transaction(function () use ($request, $positionExist) {
                // Your database operations here
                if ($positionExist) {
                    $listExist = Qcm::where('chapter_id', $request->chapter_id)->where('category', $request->category)->get();
                    $positionExist->position = count($listExist) + 1;
                    $positionExist->save();
                }
                $qcm = new Qcm();
                $qcm->question = $request->question;
                $qcm->title = $request->title;
                $qcm->position = $request->position;
                $qcm->chapter_id = $request->chapter_id;
                $qcm->score = $request->score;
                if ($request->has('time')) {
                    $qcm->time = $request->time;
                }
                $qcm->category = $request->category;
                $qcm->level = $request->level;
                if ($request->has('image')) {
                    $image = $request->image;
                    $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                    $image->move(base_path('/public/images/qcm/'), $name); // your folder path
                    $qcm->image = env('APP_URL') . '/images/qcm/' . $name;
                }
                $qcm->status = $request->status;
                $qcm->pay = $request->pay;
                $qcm->diploma_id = $request->diploma_id;
                $qcm->subject_id = $request->subject_id;
                $qcm->descriptions = $request->descriptions;
                $qcm->save();
                foreach ($request->answers as $answer) {
                    $positionAnswerExist = Answerqcm::where('qcm_id', $qcm->id)
                        ->where('position', $answer['position'])->first();
                    $answerqcm = new Answerqcm();
                    if ($positionAnswerExist) {
                        $listAnswersExist = Answerqcm::where('qcm_id', $qcm->id)->get();
                        $positionAnswerExist->position = count($listAnswersExist) + 1;
                        $positionAnswerExist->save();
                    }
                    $answerqcm->answer = $answer['answer'];
                    $answerqcm->correct = $answer['correct'];
                    $answerqcm->position = $answer['position'];
                    $answerqcm->qcm_id = $qcm->id;
                    $answerqcm->save();
                }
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

    public function updateQcm($QcmId, $request)
    {

        $qcm = Qcm::find($QcmId);
        $positionExist = Qcm::where('chapter_id', $request->chapter_id)->where('category', $request->category)
            ->where('position', $request->position)->first();
        DB::transaction(function () use ($qcm, $request, $positionExist) {
            if ($positionExist) {
                $positionExist->position = $qcm->position;
                $positionExist->save();
            }
            $qcm->question = $request->question;
            $qcm->title = $request->title;
            $qcm->position = $request->position;
            $qcm->chapter_id = $request->chapter_id;
            $qcm->score = $request->score;
            if ($request->has('time')) {
                $qcm->time = $request->time;
            }
            $qcm->category = $request->category;
            $qcm->level = $request->level;
            if ($request->has('image')) {
                $image = $request->image;
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/qcm/'), $name); // your folder path
                $qcm->image = env('APP_URL') . '/images/qcm/' . $name;
            }
            $qcm->status = $request->status;
            $qcm->pay = $request->pay;
            $qcm->diploma_id = $request->diploma_id;
            $qcm->subject_id = $request->subject_id;
            $qcm->descriptions = $request->descriptions;

            $qcm->save();
        });
        return $qcm;

    }

    public function addAnswerQcm($request)
    {
        $answerqcm = new Answerqcm();
        $positionAnswerExist = Answerqcm::where('qcm_id', $request->qcm_id)
            ->where('position', $request->position)->first();
        DB::transaction(function () use ($answerqcm, $request, $positionAnswerExist) {
            if ($positionAnswerExist) {
                $listAnswersExist = Answerqcm::where('qcm_id', $request->qcm_id)->get();
                $positionAnswerExist->position = count($listAnswersExist) + 1;
                $positionAnswerExist->save();
            }
            $answerqcm->answer = $request->answer;
            $answerqcm->correct = $request->correct;
            $answerqcm->position = $request->position;
            $answerqcm->qcm_id = $request->qcm_id;

            $answerqcm->save();
        });
        return $answerqcm;
    }

    public function updateAnswerQcm($QcmId, $request)
    {
        $answerqcm = Answerqcm::find($QcmId);
        DB::transaction(function () use ($answerqcm, $request) {
            $positionAnswerExist = Answerqcm::where('qcm_id', $answerqcm->qcm_id)
                ->where('position', $request->position)->first();
            if ($positionAnswerExist) {
                $positionAnswerExist->position = $answerqcm->position;
                $positionAnswerExist->save();
            }
            $answerqcm->answer = $request->answer;
            $answerqcm->correct = $request->correct;
            $answerqcm->position = $request->position;
            $answerqcm->save();
        });
        return $answerqcm;

    }

    public function deleteAnswerQcm($QcmId)
    {
        $answerqcm = Answerqcm::find($QcmId);
        $answerqcm->delete();
        return true;
    }

    public function list($request)
    {
        $pg = false;
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $orderByType = $request->orderByType;

        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $list = new Collection();
        $list = Qcm::where('chapter_id', $request->chapter_id)->where('category', $request->category)
            ->orderBy('position', $orderByType);

        if ($pg) {
            $list = $list->paginate($per_page);
        } else {
            $list = $list->get();
        }
        return $list;

    }

    public function listUserAnswers($request)
    {
        $userId = Auth::user()->id;
        $today = Carbon::today();
        $subscription = Subscription::where('user_id', $userId)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where('status', 'SUCCESS')
            ->first();
        $allQcm = Qcm::where('chapter_id', $request->chapter_id)
            ->where('category', $request->category)
            ->where('status', 'ACTIVE')
            /*->where(function ($query) use ($request) {
                $query->whereHas("users", function ($q) use ($request) {
                    $q->where("user_id", $request->user_id);
                })
                    ->orWhereDoesntHave("users");
            })*/
            ->orderBy('position', 'DESC')
            ->get();
        if ($subscription) {
            $list = $allQcm;
        } else {
            $list = Qcm::where('chapter_id', $request->chapter_id)
                ->where('category', $request->category)
                ->where('status', 'ACTIVE')
                ->where('pay', false)
                ->orWhere(function ($query) use ($userId, $request) {
                    $query->whereHas('users', function ($innerQuery) use ($userId, $request) {
                        $innerQuery->where('user_id', $userId)
                            ->where('qcms.category', $request->category)
                            ->where('qcms.status', 'ACTIVE')
                            ->where('qcms.chapter_id', $request->chapter_id);
                    });
                })
                ->orderBy('position', 'DESC')
                ->get();
        }

        return ["list" => $list, "total" => count($allQcm)];

    }

    public function listUserAnswersQcmDeath($request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $message = false ;
        $subscription = Subscription::where('user_id', $user->id)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where('status', 'SUCCESS')
            ->first();
        $allQcm = Qcm::where('chapter_id', $request->chapter_id)
            ->where('status', 'ACTIVE')
            ->orderBy('position', 'DESC')
            ->get();
        if ($subscription) {
            $list = $allQcm;
        } else {
            $used = false;
            $today = Carbon::now()->startOfDay(); // Get the start of today as a Carbon instance

            $list = Qcm::where(function ($query) use ($user, $request, $today) {
                $query->whereHas('users', function ($innerQuery) use ($user, $request, $today) {
                    $innerQuery->where('user_id', $user->id)
                        ->where('qcms.status', 'ACTIVE')
                        ->where('qcms.pay', 1)
                        ->where('qcms.chapter_id', $request->chapter_id)
                        ->where(function ($q) use ($user, $request, $today) {
                            $q->where('qcm_user.created_at', '>=', $today)
                            ->orWhere('qcm_user.updated_at', '>=', $today); // Specify the correct pivot table name and 'created_at' column
                        });
                });
            })
                ->orderBy('position', 'DESC')
                ->get();

            if(count($list)>0){
                $list=[];
                $message = "qcm death used today";
            }else{
                $list = Qcm::where('chapter_id', $request->chapter_id)
                    ->where('status', 'ACTIVE')
                    ->where('pay', 1)
                    ->orderBy('position', 'DESC')
                    ->get();
            }

        }

        return ["list" => $list, "total" => count($allQcm) , "message" => $message];

    }
    public function listUserAnswersQcmHazard($request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $message = false ;
        $subscription = Subscription::where('user_id', $user->id)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where('status', 'SUCCESS')
            ->first();
        if($subscription) {
            $allQcm = Qcm::where('chapter_id', $request->chapter_id)
                ->where('status', 'ACTIVE')
                ->orderBy('position', 'DESC')
                ->get();
            $allQcm = $allQcm->shuffle();

            $allFlashcard = Flashcard::where('chapter_id', $request->chapter_id)
                ->where('status', 'ACTIVE')
                ->orderBy('position', 'DESC')
                ->get();
            $allFlashcard = $allFlashcard->shuffle();
        }else{
            $allQcm = Qcm::where('chapter_id', $request->chapter_id)
                ->where('status', 'ACTIVE')
                ->where('pay', 1)
                ->orderBy('position', 'DESC')
                ->get();
            $allQcm = $allQcm->shuffle();

            $allFlashcard = Flashcard::where('chapter_id', $request->chapter_id)
                ->where('status', 'ACTIVE')
                ->where('pay', 1)
                ->orderBy('position', 'DESC')
                ->get();
            $allFlashcard = $allFlashcard->shuffle();
        }


        return ["listQcm" => $allQcm, "listFlashcard" => $allFlashcard ];

    }
    public function createUserAnswer($request)
    {
        $qcm_user = QcmUser::where('qcm_id', $request->qcm_id)->where('user_id', $request->user_id)->first();
        if (!$qcm_user) {
            $qcm_user = new QcmUser();
        }
        DB::transaction(function () use ($qcm_user, $request) {
            $qcm_user->qcm_id = $request->qcm_id;
            $qcm_user->user_id = $request->user_id;
            $qcm_user->correct = $request->correct;
            $qcm_user->save();
        });
        return $qcm_user;
    }
}
