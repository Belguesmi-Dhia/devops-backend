<?php

namespace App\Http\Resources\FrontOffice\Comment;


use App\Http\Resources\FrontOffice\Media\UserResource;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class CommentResource extends JsonResource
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
            'comment' => $this->comment,
            'total_likes' => $this->like,
            'user' => new UserResource($this->user),
            'comments_child' => CommentChildsResource::collection(Comment::where('parent_id',$this->id)->get()) ?? "",
            'like' => CommentLike::where('user_id',Auth::user()->id)->where('comment_id',$this->id)->count() ?? 0,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
