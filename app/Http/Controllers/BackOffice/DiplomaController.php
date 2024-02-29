<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Repositories\DiplomaRepository;
use App\Repositories\NewsRepository;
use Illuminate\Http\Request;

class DiplomaController extends Controller
{
    private DiplomaRepository $DiplomaRepository;

    public function __construct(DiplomaRepository $DiplomaRepository)
    {
        $this->DiplomaRepository = $DiplomaRepository;
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $diplomas = $this->DiplomaRepository->getAlldiploma($request);
        return response()->json([
            'entity' => 'Diploma',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? DiplomaResource::collection($diplomas->items()) : DiplomaResource::collection($diplomas),
            'paginator' => $request->paginate == 1 ? $this->getPagination($diplomas) : []
        ], 200);
    }

}
