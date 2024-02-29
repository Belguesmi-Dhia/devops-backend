<?php

namespace App\Http\Resources\BackOffice\Chapter;

use App\Http\Resources\BackOffice\Flashcard\FlashcardResource;
use App\Http\Resources\BackOffice\Flashcard\FlashcardSimpleResource;
use App\Http\Resources\BackOffice\Qcm\QcmResource;
use App\Http\Resources\BackOffice\Qcm\QcmSimpleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChapterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'qcms' => QcmSimpleResource::collection($this->qcms),
            'flashcards' => FlashcardSimpleResource::collection($this->flash_cards),
            'created_at' => $this->created_at,
        ];
    }
}
