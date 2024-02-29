<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Http\Resources\BackOffice\Subject\SubjectResource;
use App\Http\Resources\FrontOffice\OfficialDateResource;
use App\Models\OfficialDate;
use App\Repositories\NewsRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Http\Request;

class OfficialDateController extends Controller
{

    public function index(Request $request)
    {
        $officialDate = OfficialDate::all();

        return response()->json([
            'entity' => 'OfficialDate',
            'action' => 'all',
            'result' => 'success',
            'data' => OfficialDateResource::collection($officialDate),
        ], 200);


    }
}
