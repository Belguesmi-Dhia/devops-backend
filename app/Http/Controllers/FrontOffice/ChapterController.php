<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Chapter\ChapterSimpleResource;
use App\Repositories\ChapterRepository;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    private ChapterRepository $ChapterRepository;

    public function __construct(ChapterRepository $ChapterRepository)
    {
        $this->ChapterRepository = $ChapterRepository;
        $this->middleware('role:student');
    }

    public function index(Request $request)
    {
        $chapters = $this->ChapterRepository->getAllChapters($request);

        return response()->json([
            'entity' => 'Chapter',
            'action' => 'all',
            'result' => 'success',
            'data' => ChapterSimpleResource::collection($chapters)
        ], 200);
    }

}
