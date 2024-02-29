<?php

namespace App\Http\Resources\FrontOffice;

use App\Http\Resources\FrontOffice\Chapter\ChapterSimpleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecurringThemeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" =>$this->id ,
            "chapter" => new ChapterSimpleResource($this->chapter),
            "title" => $this->title,
           // "percent" => $this->percent,
            "created_at" => $this->created_at,
        ];
    }
}
