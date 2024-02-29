<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Chapter\ChapterResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Repositories\ChapterRepository;
use App\Repositories\NewsRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    private ChapterRepository $ChapterRepository;

    public function __construct(ChapterRepository $ChapterRepository)
    {
        $this->ChapterRepository = $ChapterRepository;
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $chapters = $this->ChapterRepository->getAll($request);

        return response()->json([
            'entity' => 'Chapter',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? ChapterResource::collection($chapters->items()) : ChapterResource::collection($chapters),
            'paginator' => $request->paginate == 1 ? $this->getPagination($chapters) : []
        ], 200);
    }

}
