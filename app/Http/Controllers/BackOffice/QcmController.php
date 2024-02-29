<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Qcm\QcmListResource;
use App\Http\Resources\BackOffice\Qcm\QcmResource;
use App\Repositories\QcmRepository;
use Illuminate\Http\Request;

class QcmController extends Controller
{
    private QcmRepository $qcmRepository;

    public function __construct(QcmRepository $qcmRepository)
    {
        $this->qcmRepository = $qcmRepository;
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $qcms = $this->qcmRepository->getAllQcm($request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? QcmResource::collection($qcms->items()) : QcmResource::collection($qcms),
            'paginator' => $request->paginate == 1 ? $this->getPagination($qcms) : []
        ], 200);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'question' => 'required',
            'position' => 'required',
            'answers' => 'required',
            'chapter_id' => 'required|exists:chapters,id',
            'category' => 'required|in:HAZARD,STANDARD,DEATH',
            'level' => 'required|in:EASY,MEDIUM,DIFFICULT',
            'status' => 'required|in:ACTIVE,DISABLED,PENDING,ARCHIVE'
        ]);
        $qcm = $this->qcmRepository->createQcm($request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'store',
            'result' => 'success',
            'data' => $qcm
        ], 201);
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

    public function update($id, Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'question' => 'required',
            'position' => 'required',
            'chapter_id' => 'required|exists:chapters,id',
            'score' => 'required',
            'time' => 'required',
            'category' => 'required|in:HAZARD,STANDARD,DEATH',
            'level' => 'required|in:EASY,MEDIUM,DIFFICULT',
           // 'image' => 'required',
            'status' => 'required|in:ACTIVE,DISABLED'
        ]);
        $this->qcmRepository->updateQcm($id, $request);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }
    public function addQcmAnswer(Request $request)
    {
        $this->validate($request, [
            'answer' => 'required',
            'correct' => 'required',
            'position' => 'required',
            'qcm_id' => 'required|exists:qcms,id'
        ]);
        $this->qcmRepository->addAnswerQcm($request);
        return response()->json([
            'entity' => 'QcmAnswer',
            'action' => 'add',
            'result' => 'success'
        ], 200);
    }
    public function updateQcmAnswer($id, Request $request)
    {

        $this->qcmRepository->updateAnswerQcm($id, $request);

        return response()->json([
            'entity' => 'QcmAnswer',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }
    public function deleteQcmAnswer($id)
    {
        $this->qcmRepository->deleteAnswerQcm($id);
        return response()->json([
            'entity' => 'QcmAnswer',
            'action' => 'delete',
            'result' => 'success'
        ], 200);
    }
    public function destroy($id)
    {
        $this->qcmRepository->deleteQcm($id);

        return response()->json([
            'entity' => 'Qcm',
            'action' => 'delete',
            'result' => 'success'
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
            'data' => $request->paginate == 1 ? QcmListResource::collection($list->items()) : QcmListResource::collection($list),
            'paginator' => $request->paginate == 1 ? $this->getPagination($list) : []
        ], 200);
    }
}
