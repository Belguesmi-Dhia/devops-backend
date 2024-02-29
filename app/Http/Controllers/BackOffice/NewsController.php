<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Repositories\NewsRepository;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    private NewsRepository $NewsRepository;

    public function __construct(NewsRepository $NewsRepository)
    {
        $this->NewsRepository = $NewsRepository;
        $this->middleware('role:admin');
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

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);
         $news = $this->NewsRepository->createNews($request);

        return response()->json([
            'entity' => 'News',
            'action' => 'store',
            'result' => 'success',
            'data'=> $news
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

    public function update($id, Request $request)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);

        $this->NewsRepository->updateNews($id, $request);

        return response()->json([
            'entity' => 'News',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }

    public function destroy($id)
    {
        $this->NewsRepository->deleteNews($id);

        return response()->json([
            'entity' => 'News',
            'action' => 'delete',
            'result' => 'success'
        ], 200);
    }
}
