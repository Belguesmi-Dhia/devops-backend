<?php

namespace App\Http\Resources\FrontOffice\Flashcard;

use App\Http\Resources\BackOffice\Chapter\ChapterResource;
use App\Http\Resources\BackOffice\Chapter\ChapterSimpleResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaResource;
use App\Http\Resources\BackOffice\Diploma\DiplomaSimpleResource;
use App\Http\Resources\BackOffice\Subject\SubjectResource;
use App\Http\Resources\BackOffice\Subject\SubjectSimpleResource;
use App\Models\Diploma;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class FlashCardUserAnswerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $difficult= "";
        if(!$this->users->isEmpty()){
            foreach ($this->users as $user){
                if($user->id == Auth::user()->id){
                    $difficult = $user->pivot->difficult;
                }
            }
        }
        return [
            'id' => $this->id,
            'position' => $this->position,
            'pay' => $this->pay ?? "",
            'difficult' => $difficult
        ];
    }
}
