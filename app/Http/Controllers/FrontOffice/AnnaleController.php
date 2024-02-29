<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Http\Resources\BackOffice\Subject\SubjectResource;
use App\Http\Resources\FrontOffice\AnnaleResource;
use App\Models\Annale;
use App\Repositories\NewsRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Http\Request;

class AnnaleController extends Controller
{


    public function index(Request $request)
    {
        $annales = Annale::all();

        return response()->json([
            'entity' => 'Annale',
            'action' => 'all',
            'result' => 'success',
            'data' => AnnaleResource::collection($annales),
        ], 200);
    }

}
