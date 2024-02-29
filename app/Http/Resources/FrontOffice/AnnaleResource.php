<?php

namespace App\Http\Resources\FrontOffice;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnnaleResource extends JsonResource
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
            "title" => $this->title,
            "year" => $this->year,
            "subject" => $this->subject,
            "corrected" => $this->corrected,
            "created_at" => $this->created_at,
        ];
    }
}
