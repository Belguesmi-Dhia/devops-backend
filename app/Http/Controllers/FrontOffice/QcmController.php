<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Flashcard\FlashcardResource;
use App\Http\Resources\FrontOffice\Qcm\QcmResource;
use App\Http\Resources\FrontOffice\Qcm\QcmUserAnswerResource;
use App\Repositories\QcmRepository;
use Illuminate\Http\Request;

class QcmController extends Controller
{
    private QcmRepository $qcmRepository;

    public function __construct(QcmRepository $qcmRepository)
    {
        $this->qcmRepository = $qcmRepository;
        $this->middleware('role:student');
    }

    public function index(Request $request)
    {
        $qcms = $this->qcmRepository->getAllQcm($request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'all',
            'result' => 'success',
            'data' => QcmResource::collection($qcms),
        ], 200);
    }

    public function show($id)
    {

        $qcm = $this->qcmRepository->getQcmById($id);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'show',
            'result' => 'success',
            'data' => new QcmResource($qcm)
        ], 200);
    }


    public function list(Request $request)
    {
        $list = $this->qcmRepository->list($request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'list',
            'result' => 'success',
            'total' => count($list),
            'data' => QcmResource::collection($list)
        ], 200);
    }
    public function listUserAnswers(Request $request)
    {
        $list = $this->qcmRepository->listUserAnswers($request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'list',
            'result' => 'success',
            'data' => QcmUserAnswerResource::collection($list['list']),
            'total' => $list['total'],
        ], 200);
    }
    public function listUserAnswersQcmDeath(Request $request)
    {
        $list = $this->qcmRepository->listUserAnswersQcmDeath($request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'list',
            'result' => 'success',
            'data' => QcmUserAnswerResource::collection($list['list']),
            'total' => $list['total'],
            'message' => $list['message']
        ], 200);
    }
    public function listUserAnswersQcmHazard(Request $request)
    {
        $list = $this->qcmRepository->listUserAnswersQcmHazard($request);
        return response()->json([
            'entity' => 'Qcm',
            'action' => 'list',
            'result' => 'success',
            'qcm' => QcmResource::collection($list['listQcm']),
            'flashcard' => FlashcardResource::collection($list['listFlashcard']),
        ], 200);
    }
    public function createUserAnswer(Request $request)
    {
        $this->validate($request, [
            'correct' => 'required',
            'user_id' => 'required|exists:users,id',
            'qcm_id' => 'required|exists:qcms,id'
        ]);
         $this->qcmRepository->createUserAnswer($request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'createUserAnswer',
            'result' => 'success'
        ], 200);
    }
}
