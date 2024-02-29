<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Flashcard\FlashCardListResource;
use App\Http\Resources\BackOffice\Flashcard\FlashcardResource;
use App\Http\Resources\BackOffice\Qcm\QcmResource;
use App\Repositories\FlashcardRepository;
use App\Repositories\QcmRepository;
use Illuminate\Http\Request;

class FlashcardController extends Controller
{
    private FlashcardRepository $flashcardRepository;

    public function __construct(FlashcardRepository $flashcardRepository)
    {
        $this->flashcardRepository = $flashcardRepository;
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $flashcards = $this->flashcardRepository->getAllFlashcards($request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? FlashcardResource::collection($flashcards->items()) : FlashcardResource::collection($flashcards),
            'paginator' => $request->paginate == 1 ? $this->getPagination($flashcards) : []
        ], 200);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'question' => 'required',
            'position' => 'required',
            'answer' => 'required',
            'chapter_id' => 'required|exists:chapters,id',
              'title' => 'required',
           // 'category' => 'required|in:HAZARD,STANDARD,DEATH',
            'level' => 'required|in:EASY,MEDIUM,DIFFICULT',
            'status' => 'required|in:ACTIVE,DISABLED,PENDING,ARCHIVE'
        ]);
       $this->flashcardRepository->createFlashcards($request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'store',
            'result' => 'success'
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

    public function update($id, Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'question' => 'required',
            'position' => 'required',
            'chapter_id' => 'required|exists:chapters,id',
            //'score' => 'required',
            //'time' => 'required',
            //'category' => 'required|in:HAZARD,STANDARD,DEATH',
            'level' => 'required|in:EASY,MEDIUM,DIFFICULT',
            'status' => 'required|in:ACTIVE,DISABLED'
        ]);
        $this->flashcardRepository->updateFlashcards($id, $request);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }

    public function destroy($id)
    {
        $this->flashcardRepository->deleteFlashcards($id);

        return response()->json([
            'entity' => 'Flashcard',
            'action' => 'delete',
            'result' => 'success'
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
            'data' => $request->paginate == 1 ? FlashCardListResource::collection($list->items()) : FlashCardListResource::collection($list),
            'paginator' => $request->paginate == 1 ? $this->getPagination($list) : []
        ], 200);
    }
}
