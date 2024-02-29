<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\News\NewsResource;
use App\Repositories\NewsRepository;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    private NewsRepository $NewsRepository;

    public function __construct(NewsRepository $NewsRepository)
    {
        $this->NewsRepository = $NewsRepository;
        $this->middleware('role:student');
    }

    public function index(Request $request)
    {
        $Newss = $this->NewsRepository->getAllNews($request);

        return response()->json([
            'entity' => 'News',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? NewsResource::collection($Newss->items()) : NewsResource::collection($Newss),
            'paginator' => $request->paginate == 1 ? $this->getPagination($Newss) : []
        ], 200);
    }

    public function show($id)
    {

        $news = $this->NewsRepository->getNewsById($id);

        return response()->json([
            'entity' => 'News',
            'action' => 'show',
            'result' => 'success',
            'data' => new NewsResource($news)
        ], 200);
    }


}
