<?php

namespace App\Http\Resources\FrontOffice\Qcm;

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

class QcmUserAnswerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $correct= "";
        $users = $this->users;

        if(!$users->isEmpty()){
            foreach ($this->users as $user){
                if($user->id == Auth::user()->id){
                    $correct = $user->pivot->correct;
                }
            }
        }
        return [
            'id' => $this->id,
            'position' => $this->position,
            'pay' => $this->pay ?? "",
            'correct' => $correct,

        ];
    }
}
