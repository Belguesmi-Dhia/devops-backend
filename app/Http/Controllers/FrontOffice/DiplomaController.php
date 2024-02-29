<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Diploma\DiplomaSimpleResource;
use App\Repositories\DiplomaRepository;
use Illuminate\Http\Request;

class DiplomaController extends Controller
{
    private DiplomaRepository $DiplomaRepository;

    public function __construct(DiplomaRepository $DiplomaRepository)
    {
        $this->DiplomaRepository = $DiplomaRepository;
        $this->middleware('role:student', ['except' => ['index']]);
    }

    public function index(Request $request)
    {
        $diplomas = $this->DiplomaRepository->getAlldiploma($request);
        return response()->json([
            'entity' => 'Diploma',
            'action' => 'all',
            'result' => 'success',
            'data' =>DiplomaSimpleResource::collection($diplomas)
        ], 200);
    }

}
