<?php

namespace App\Http\Resources\BackOffice\Qcm;

use App\Http\Resources\BackOffice\Chapter\ChapterResource;
use App\Http\Resources\BackOffice\Chapter\ChapterSimpleResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\BackOffice\Subject\SubjectResource;
use App\Http\Resources\BackOffice\Subject\SubjectSimpleResource;
use App\Models\Diploma;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QcmResource extends JsonResource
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
            'title' => $this->title,
            'question' => $this->question,
            'position' => $this->position,
            'score' => $this->score ?? "",
            'time' => $this->time ?? "",
            'category' => $this->category ?? "",
            'level' => $this->level ?? "",
            'image' => $this->image ?? "",
            'status' => $this->status ?? "",
            'descriptions' => $this->descriptions ?? "",
            'pay' => $this->pay ?? "",
            'created_at' => $this->created_at,
            'answers' => QcmAnswerResource::collection($this->answerqcms),
            'chapter' => new ChapterSimpleResource($this->chapter),
            'subject' =>  new SubjectSimpleResource($this->subject),
            'diploma' => new DiplomaSimpleResource($this->diploma)
        ];
    }
}
