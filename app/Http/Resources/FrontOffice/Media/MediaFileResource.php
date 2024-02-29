<?php

namespace App\Http\Resources\FrontOffice\Media;

use App\Http\Resources\FrontOffice\Comment\CommentResource;
use App\Models\Comment;
use App\Models\Favorite;
use App\Models\Like;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class MediaFileResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'path' => $this->path ?? "",
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
