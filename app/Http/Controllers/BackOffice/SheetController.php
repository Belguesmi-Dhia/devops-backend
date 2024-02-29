<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\Sheet\SheetResource;
use App\Repositories\SheetRepository;
use Illuminate\Http\Request;

class SheetController extends Controller
{
    private SheetRepository $SheetRepository;

    public function __construct(SheetRepository $SheetRepository)
    {
        $this->SheetRepository = $SheetRepository;
        $this->middleware('role:admin');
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

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'file' => 'required',
            'chapter_id' => 'required|exists:chapters,id',
            'subject_id' => 'required|exists:subjects,id',
            'diploma_id' => 'required|exists:diplomas,id'
        ]);
        $sheet = $this->SheetRepository->createSheet($request);
        if($sheet== 'error pages'){
            return response()->json(['error' => 'PDF must have at least two pages.'], 400);
        }else {
            return response()->json([
                'entity' => 'Sheet',
                'action' => 'store',
                'result' => 'success',
            ], 200);
        }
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

    public function update($id, Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'chapter_id' => 'required|exists:chapters,id',
            'subject_id' => 'required|exists:subjects,id',
            'diploma_id' => 'required|exists:diplomas,id'
        ]);

        $sheet = $this->SheetRepository->updateSheet($id, $request);
        if($sheet== 'error pages'){
            return response()->json(['error' => 'PDF must have at least two pages.'], 400);
        }else {
            return response()->json([
                'entity' => 'Sheet',
                'action' => 'update',
                'result' => 'success'
            ], 200);
        }
    }

    public function destroy($id)
    {
        $this->SheetRepository->deleteSheet($id);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'delete',
            'result' => 'success'
        ], 200);
    }
    public function createPrices( Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'price' => 'required',
            'sheet_id' => 'required|exists:sheets,id'
        ]);

        $this->SheetRepository->createPrice( $request);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }
    public function updatePrices($id, Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'price' => 'required',
            'sheet_id' => 'required|exists:sheets,id'
        ]);

        $this->SheetRepository->updatePrice($id, $request);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }
    public function deletePrices($id)
    {

        $this->SheetRepository->deletePrice($id);

        return response()->json([
            'entity' => 'Sheet',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }
}
