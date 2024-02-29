<?php

namespace App\Repositories;


use App\Models\Flashcard;
use App\Models\FlashcardUser;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class FlashcardRepository
{
    public function getAllFlashcards($request)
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
        $Flashcards = new Collection();
        $Flashcards = Flashcard::where(function ($q) use ($filter,$request) {
            if($request->filter) {
                $q->where('title', 'LIKE', '%' . $filter . '%');
            }
            if($request->chapter_id){
                $q->where('chapter_id', $request->chapter_id);
            }
            if($request->diploma_id){
                $q->where('diploma_id', $request->diploma_id);
            }
            if($request->subject_id){
                $q->where('subject_id', $request->subject_id);
            }
            if($request->status){
                $q->where('status', $request->status);
            }
            if($request->pay == "1"){
                $q->where('pay', 1);
            }
            if($request->pay == "0"){
                $q->where('pay', 0);
            }
        })->orderBy($orderBy, $orderByType);
        if ($pg) {
            $Flashcards = $Flashcards->paginate($per_page);
        } else {
            $Flashcards = $Flashcards->get();
        }
        return $Flashcards;

    }

    public function getFlashcardsById($FlashcardsId)
    {
        return Flashcard::findOrFail($FlashcardsId);
    }

    public function deleteFlashcards($FlashcardsId)
    {
        DB::transaction(function () use ($FlashcardsId) {
            Flashcard::destroy($FlashcardsId);
        });
    }

    public function createFlashcards($request)
    {
        try {
            $positionExist = Flashcard::where('chapter_id', $request->chapter_id)->where('category', $request->category)
                ->where('position', $request->position)->first();
            DB::transaction(function () use ($request,$positionExist) {
                if ($positionExist) {
                    $listExist = Flashcard::where('chapter_id', $request->chapter_id)->where('category', $request->category)->get();
                    $positionExist->position = count($listExist) + 1;
                    $positionExist->save();
                }
                // Your database operations here
                $flashcards = new Flashcard();
                $flashcards->question = $request->question;
                $flashcards->answer = $request->answer;
                if ($request->has('correct')) {
                    $flashcards->correct = $request->correct;
                }
                $flashcards->question = $request->question;
                $flashcards->title = $request->title;
                $flashcards->position = $request->position;
                $flashcards->chapter_id = $request->chapter_id;
                if ($request->has('score')) {
                    $flashcards->score = $request->score;
                }
                if ($request->has('time')) {
                    $flashcards->time = $request->time;
                }
                if ($request->has('category')) {
                    $flashcards->category = $request->category;
                }
                $flashcards->level = $request->level;
                if ($request->has('image')) {
                    $image = $request->image;
                    $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                    $image->move(base_path('/public/images/flashcards/'), $name); // your folder path
                    $flashcards->image = env('APP_URL') . '/images/flashcards/' . $name;
                }
                $flashcards->status = $request->status;
                $flashcards->pay = $request->pay;
                $flashcards->diploma_id = $request->diploma_id;
                $flashcards->subject_id = $request->subject_id;
                $flashcards->descriptions = $request->descriptions;
                $flashcards->save();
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

    public function updateFlashcards($FlashcardsId, $request)
    {
        $flashcards = Flashcard::find($FlashcardsId);
        $positionExist = Flashcard::where('chapter_id', $request->chapter_id)->where('category', $request->category)
            ->where('position', $request->position)->first();
        DB::transaction(function () use ($flashcards, $request,$positionExist) {
            if ($positionExist) {
                $positionExist->position = $flashcards->position;
                $positionExist->save();
            }
            $flashcards->question = $request->question;
            $flashcards->answer = $request->answer;
            if($request->has('correct')) {
                $flashcards->correct = $request->correct;
            }
            $flashcards->question = $request->question;
            $flashcards->title = $request->title;
            $flashcards->position = $request->position;
            $flashcards->chapter_id = $request->chapter_id;
            if ($request->has('score')) {
                $flashcards->score = $request->score;
            }
            if ($request->has('time')) {
                $flashcards->time = $request->time;
            }
            if ($request->has('category')) {
                $flashcards->category = $request->category;
            }
            $flashcards->level = $request->level;
            if ($request->has('image')) {
                $image = $request->image;
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/flashcards/'), $name); // your folder path
                $flashcards->image = env('APP_URL') . '/images/flashcards/' . $name;
            }
            $flashcards->status = $request->status;
            $flashcards->pay = $request->pay;
            $flashcards->diploma_id = $request->diploma_id;
            $flashcards->subject_id = $request->subject_id;
            $flashcards->descriptions = $request->descriptions;
            $flashcards->save();
        });
        return $flashcards;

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
        $list = Flashcard::where('chapter_id', $request->chapter_id)
            ->orderBy('position', $orderByType);

        if ($pg) {
            $list = $list->paginate($per_page);
        } else {
            $list = $list->get();
        }
        return $list;

    }
    public function createUserAnswer($request)
    {
        $flashcard_user = FlashcardUser::where('user_id',$request->user_id)->where('flashcard_id',$request->flash_card_id)->first();
        if($flashcard_user == null) {
            $flashcard_user = new FlashcardUser();
        }
        DB::transaction(function () use ($flashcard_user, $request) {
            $flashcard_user->flashcard_id = $request->flash_card_id;
            $flashcard_user->user_id = $request->user_id;
            $flashcard_user->difficult = $request->difficult;
            $flashcard_user->save();
        });
        return $flashcard_user;
    }
    public function updateUserAnswer($request)
    {
        $flashcard_user = FlashcardUser::where('user_id',$request->user_id)->where('flashcard_id',$request->flash_card_id)->first();
        DB::transaction(function () use ($flashcard_user, $request) {
            $flashcard_user->difficult = $request->difficult;
            $flashcard_user->save();
        });
        return $flashcard_user;
    }
    public function listUserAnswers($request)
    {
        $userId = Auth::user()->id;
        $today = Carbon::today();
        $subscription = Subscription::where('user_id', $userId)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();
        $allQcm = Flashcard::where('chapter_id', $request->chapter_id)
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
            $list = Flashcard::where('chapter_id', $request->chapter_id)
                ->where('category', $request->category)
                ->where('status', 'ACTIVE')
                ->where('pay', false)
                ->orWhere(function ($query) use ($userId,$request) {
                    $query->whereHas('users', function ($innerQuery) use ($userId,$request) {
                        $innerQuery->where('user_id', $userId)
                            ->where('flash_cards.category', $request->category)
                            ->where('flash_cards.status', 'ACTIVE')
                            ->where('flash_cards.chapter_id', $request->chapter_id);
                    });
                })
                ->orderBy('position', 'DESC')
                ->get();
        }
        return ["list" => $list, "total" => count($allQcm)];
    }
}
