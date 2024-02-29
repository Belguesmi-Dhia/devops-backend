<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Http\Resources\BackOffice\Subject\SubjectResource;
use App\Repositories\NewsRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    private SubjectRepository $SubjectRepository;

    public function __construct(SubjectRepository $SubjectRepository)
    {
        $this->SubjectRepository = $SubjectRepository;
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $subjects = $this->SubjectRepository->getAll($request);
        return response()->json([
            'entity' => 'Subject',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? SubjectResource::collection($subjects->items()) : SubjectResource::collection($subjects),
            'paginator' => $request->paginate == 1 ? $this->getPagination($subjects) : []
        ], 200);
    }

}
