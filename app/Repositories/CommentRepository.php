<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\CommentLike;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommentRepository
{
    public function all($request)
    {
        $comments = Comment::where('media_id', $request->media_id)->get();
        return $comments;
    }

    public function find($id)
    {
        return Comment::findOrFail($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $comment = new Comment();
            $comment->user_id = Auth::user()->id;
            $comment->media_id = $data['media_id'];
            $comment->comment = $data['comment'];
            if ($data['parent_id']){
                $comment->parent_id = $data['parent_id'];
            }
            $comment->save();
            return $comment;
        });
    }

    public function update(Comment $comment, array $data)
    {
        return DB::transaction(function () use ($comment, $data) {
            $comment->comment = $data['comment'];
            $comment->save();
            return $comment;
        });

    }
    public function delete(Comment $comment)
    {
        return DB::transaction(function () use ($comment) {
            $comment->delete();
        });
    }
    public function commentLike($comment_id,$user_id)
    {
        $comment = Comment::find($comment_id);
        $commentLike = new CommentLike();
        return DB::transaction(function () use ($commentLike , $comment_id,$user_id,$comment) {
            $commentLike->comment_id = $comment_id;
            $commentLike->user_id = $user_id;
            $commentLike->save();
            $comment->like ++ ;
            $comment->save();
        });
    }
    public function removeCommentLike($comment_id,$user_id)
    {
        CommentLike::where('user_id',$user_id)->where('comment_id',$comment_id)->delete();
    }
}
