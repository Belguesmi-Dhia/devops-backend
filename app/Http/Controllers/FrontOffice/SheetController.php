<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Sheet\SheetResource;
use App\Repositories\SheetRepository;
use Illuminate\Http\Request;

class SheetController extends Controller
{
    private SheetRepository $SheetRepository;

    public function __construct(SheetRepository $SheetRepository)
    {
        $this->SheetRepository = $SheetRepository;
        $this->middleware('role:student');
    }

    public function index(Request $request)
    {
        $Sheets = $this->SheetRepository->getAllSheet($request);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? SheetResource::collection($Sheets->items()) : SheetResource::collection($Sheets),
            'paginator' => $request->paginate == 1 ? $this->getPagination($Sheets) : []
        ], 200);
    }

    public function show($id)
    {

        $Sheet = $this->SheetRepository->getSheetById($id);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'show',
            'result' => 'success',
            'data' => new SheetResource($Sheet)
        ], 200);
    }
    public function buySheet(Request $request)
    {
        $this->validate($request, [
            //'user_id' => 'required|exists:users,id',
            'sheet_id' => 'required|exists:sheets,id'
        ]);
       $receipt_url = $this->SheetRepository->buySheet($request);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'buy',
            'result' => 'success',
            'data' => $receipt_url
        ], 200);
    }
    public function getAllUserSheet(Request $request)
    {
        $sheets = $this->SheetRepository->getAllUserSheet($request);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'buy',
            'result' => 'success',
            'data' => SheetResource::collection($sheets)
        ], 200);
    }
}
