<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Flashcard\FlashCardListResource;
use App\Http\Resources\FrontOffice\Flashcard\FlashcardResource;
use App\Http\Resources\FrontOffice\Flashcard\FlashCardUserAnswerResource;
use App\Repositories\FlashcardRepository;
use Illuminate\Http\Request;

class FlashcardController extends Controller
{
    private FlashcardRepository $flashcardRepository;

    public function __construct(FlashcardRepository $flashcardRepository)
    {
        $this->flashcardRepository = $flashcardRepository;
        $this->middleware('role:student');
    }

    public function index(Request $request)
    {
        $flashcards = $this->flashcardRepository->getAllFlashcards($request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'all',
            'result' => 'success',
            'data' =>  $request->paginate == 1 ? FlashcardResource::collection($flashcards->items()) : FlashcardResource::collection($flashcards),
        ], 200);
    }

    public function show($id)
    {

        $qcm = $this->flashcardRepository->getFlashcardsById($id);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'show',
            'result' => 'success',
            'data' => new FlashcardResource($qcm)
        ], 200);
    }

    public function list(Request $request)
    {
        $list = $this->flashcardRepository->list($request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'list',
            'result' => 'success',
            'total' => count($list),
            'data' => $request->paginate == 1 ? FlashcardResource::collection($list->items()) : FlashcardResource::collection($list),
            'paginator' => $request->paginate == 1 ? $this->getPagination($list) : []
        ], 200);
    }
    public function createUserAnswer(Request $request)
    {
        $this->validate($request, [
            'difficult' => 'required',
            'user_id' => 'required|exists:users,id',
            'flash_card_id' => 'required|exists:flash_cards,id'
        ]);
        $this->flashcardRepository->createUserAnswer($request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'createUserAnswer',
            'result' => 'success'
        ], 200);
    }
    public function updateUserAnswer(Request $request)
    {
        $this->validate($request, [
            'difficult' => 'required',
            'user_id' => 'required|exists:users,id',
            'flash_card_id' => 'required|exists:flash_cards,id'
        ]);
        $this->flashcardRepository->updateUserAnswer($request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'updateUserAnswer',
            'result' => 'success'
        ], 200);
    }
    public function listUserAnswers(Request $request)
    {
        $list = $this->flashcardRepository->listUserAnswers($request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'list',
            'result' => 'success',
            'data' => FlashCardUserAnswerResource::collection($list['list']),
            'total' => $list['total']
        ], 200);
    }
}
