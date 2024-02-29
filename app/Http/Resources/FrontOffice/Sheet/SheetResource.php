<?php

namespace App\Http\Resources\FrontOffice\Sheet;

use App\Http\Resources\BackOffice\Chapter\ChapterSimpleResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\BackOffice\Subject\SubjectSimpleResource;
use App\Models\SheetUser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class SheetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $buy = false;
        $sheetUser = SheetUser::where('sheet_id',$this->id)->where('user_id',Auth::user()->id)->first();
        if($sheetUser){
            $buy = true;
        }
        return [
            "id" => $this->id,
            "title" => $this->title,
            "description" => $this->description ?? "",
            "file" => $this->file,
            "free" => $this->free ?? "",
            "price" => $this->price ?? "",
            "member_price" => $this->member_price ?? "",
            "paying" => $this->paying,
            "status" => $this->status,
            "image" => $this->image ?? "",
            //"prices" => PriceResource::collection($this->prices),
            "created_at" => $this->created_at,
            "buy" => $buy,
            "pages" => $this->pages,

        ];
    }
}
