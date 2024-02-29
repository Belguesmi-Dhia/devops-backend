<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Subject\SubjectSimpleResource;
use App\Repositories\SubjectRepository;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    private SubjectRepository $SubjectRepository;

    public function __construct(SubjectRepository $SubjectRepository)
    {
        $this->SubjectRepository = $SubjectRepository;
        $this->middleware('role:student');
    }

    public function index(Request $request)
    {
        $subjects = $this->SubjectRepository->getAllSubjects($request);

        return response()->json([
            'entity' => 'Subject',
            'action' => 'all',
            'result' => 'success',
            'data' => SubjectSimpleResource::collection($subjects),
        ], 200);
    }

}
