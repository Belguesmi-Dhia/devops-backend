<?php

namespace App\Http\Resources\BackOffice\Flashcard;

use App\Http\Resources\BackOffice\Chapter\ChapterSimpleResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\BackOffice\Qcm\QcmAnswerResource;
use App\Http\Resources\BackOffice\Subject\SubjectSimpleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlashcardResource extends JsonResource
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
            'question' => $this->question,
            'answer' => $this->answer,
            'correct' => $this->correct ?? "",
            'position' => $this->position,
            'title' => $this->title,
            'score' => $this->score ?? "",
            'time' => $this->time ?? "",
            'category' => $this->category ?? "",
            'level' => $this->level ?? "",
            'image' => $this->image ?? "",
            'status' => $this->status ?? "",
            'descriptions' => $this->descriptions ?? "",
            'pay' => $this->pay ?? "",
            'created_at' => $this->created_at,
            'chapter' => new ChapterSimpleResource($this->chapter),
            'subject' =>  new SubjectSimpleResource($this->subject),
            'diploma' => new DiplomaSimpleResource($this->diploma),
        ];
    }
}
