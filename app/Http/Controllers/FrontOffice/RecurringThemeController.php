<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\News\NewsResource;
use App\Http\Resources\BackOffice\Subject\SubjectResource;
use App\Http\Resources\FrontOffice\RecurringThemeResource;
use App\Models\RecurringTheme;
use App\Repositories\NewsRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Http\Request;

class RecurringThemeController extends Controller
{
    public function index(Request $request)
    {
        $recurringTheme = RecurringTheme::all();

        return response()->json([
            'entity' => 'RecurringTheme',
            'action' => 'all',
            'result' => 'success',
            'data' => RecurringThemeResource::collection($recurringTheme),
        ], 200);
    }

}
