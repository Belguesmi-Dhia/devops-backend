<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Http\Resources\BackOffice\Subject\SubjectResource;
use App\Http\Resources\FrontOffice\PcgResource;
use App\Models\Pcg;
use App\Repositories\NewsRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Http\Request;

class PcgController extends Controller
{
    public function index(Request $request)
    {
        $pcgs = Pcg::all();

        return response()->json([
            'entity' => 'Pcg',
            'action' => 'all',
            'result' => 'success',
            'data' => PcgResource::collection($pcgs),
        ], 200);
    }

}
