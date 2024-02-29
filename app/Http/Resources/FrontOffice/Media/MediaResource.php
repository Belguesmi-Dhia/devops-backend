<?php

namespace App\Http\Resources\FrontOffice\Media;

use App\Http\Resources\FrontOffice\Comment\CommentResource;
use App\Models\Comment;
use App\Models\Favorite;
use App\Models\Like;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class MediaResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'file' => MediaFileResource::collection($this->mediafiles),
            'type' => $this->type ?? "",
            'description' => $this->description ?? "",
            'like' => Like::where('user_id',Auth::user()->id)->where('media_id',$this->id)->count() ?? 0,
            'total_likes' => Like::where('media_id',$this->id)->count() ?? 0,
            'status' => $this->status ,
            'user' => new UserResource($this->user),
            'group' => new GroupResource($this->group),
            'comments' => CommentResource::collection(Comment::where('media_id',$this->id)->where('parent_id',null)->get()),
            'total_comments' => Comment::where('media_id',$this->id)->count() ?? 0,
            'is_favorite' => Favorite::where('user_id',Auth::user()->id)->where('media_id',$this->id)->count() ?? 0,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
