<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Examen\ExamenReponseResource;
use App\Http\Resources\FrontOffice\Examen\ExamenResource;
use App\Http\Resources\FrontOffice\Examen\ExamenSimpleResource;
use App\Repositories\ExamenRepository;
use Illuminate\Http\Request;

class ExamenController extends Controller
{
    private ExamenRepository $examenRepository;

    public function __construct(ExamenRepository $examenRepository)
    {
        $this->examenRepository = $examenRepository;
        $this->middleware('role:student');
    }
    public function create(Request $request)
    {
        $this->validate($request, [
            'time' => 'required',
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id'
        ]);
        $examen = $this->examenRepository->createtExamen($request);

        return response()->json([
            'entity' => 'examen',
            'action' => 'create',
            'result' => 'success',
            'data' => new ExamenSimpleResource($examen)
        ], 200);
    }
    public function createReponse(Request $request)
    {
        $this->validate($request, [
            'answer' => 'required',
            'examen_questions_id' => 'required|exists:examen_questions,id'
        ]);
        $answer = $this->examenRepository->createReponse($request);

        return response()->json([
            'entity' => 'examenReponse',
            'action' => 'create',
            'result' => 'success',
            'data' => new ExamenReponseResource($answer)
        ], 200);
    }
    public function createExamenReponses(Request $request)
    {
        $this->validate($request, [
           // 'reponses' => 'required',
            'examen_id' => 'required|exists:examens,id'
        ]);
        $examen = $this->examenRepository->createExamenReponses($request);

        return response()->json([
            'entity' => 'examenReponse',
            'action' => 'create',
            'result' => 'success',
            'data' => new ExamenResource($examen)
        ], 200);
    }
    public function listReponses(Request $request)
    {
        $this->validate($request, [
            'examen_id' => 'required|exists:examens,id'
        ]);
        $examen = $this->examenRepository->get($request->examen_id);

        return response()->json([
            'entity' => 'examen',
            'action' => 'listReponses',
            'result' => 'success',
            'data' => new ExamenResource($examen)
        ], 200);
    }
    public function get($id)
    {
        $examen = $this->examenRepository->get($id);

        return response()->json([
            'entity' => 'examen',
            'action' => 'get',
            'result' => 'success',
            'data' => new ExamenSimpleResource($examen)
        ], 200);
    }
}
