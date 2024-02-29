<?php

namespace App\Http\Resources\BackOffice\Sheet;

use App\Http\Resources\BackOffice\Chapter\ChapterSimpleResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\BackOffice\Subject\SubjectSimpleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SheetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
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
            "chapter" => new ChapterSimpleResource($this->chapter),
            "subject" => new SubjectSimpleResource($this->subject),
            "diploma" => new DiplomaSimpleResource($this->diploma),
            //"prices" => PriceResource::collection($this->prices),
            "created_at" => $this->created_at,
            "pages" => $this->pages,
        ];
    }
}
