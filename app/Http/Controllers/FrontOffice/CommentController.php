<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Comment\CommentResource;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Repositories\CommentRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    private $commentRepository;

    public function __construct(CommentRepository $commentRepository)
    {
        $this->commentRepository = $commentRepository;
        $this->middleware('role:student');

    }

    public function index(Request $request)
    {
        $comments = $this->commentRepository->all($request);
        return response()->json(['data' => CommentResource::collection($comments)], 200);

    }

    public function show($id)
    {
        $comment = $this->commentRepository->find($id);
        return response()->json(['data' => new CommentResource($comment)], 200);

    }

    public function store(Request $request)
    {
        $request->validate([
            'media_id' => 'required|exists:medias,id',
            'comment' => 'required|string',
            'like' => 'integer',
        ]);

        $comment = $this->commentRepository->create($request->all());

        return response()->json(['message' => 'comment created successfully', 'data' => new CommentResource($comment)], 200);

    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'comment' => 'string',
        ]);

        $comment = $this->commentRepository->find($id);
        $user = Auth::user();
        if ($user->id == $comment->user_id) {
            $comment = $this->commentRepository->update($comment, $request->all());

            return response()->json(['message' => 'comment updated successfully', 'data' => new CommentResource($comment)], 200);
        } else {
            return response()->json(['message' => 'You are not authorized to update this comment.'], 403);
        }
    }
    public function likeComment($id)
    {
        $user = Auth::user();
        $comment = Comment::find($id);
        $commentLike = CommentLike::where('user_id',$user->id)->where('comment_id',$comment->id)->get();
        if(count($commentLike) == 0) {
            $this->commentRepository->commentLike($id, $user->id);
            return response()->json(['message' => 'Comment like successfully']);
        }else{
            return response()->json(['message' => 'Can not like the comment'],403);
        }
    }
    public function removeLikeComment($id)
    {
        $user = Auth::user();
        $comment = Comment::find($id);
        $commentLike = CommentLike::where('user_id',$user->id)->where('comment_id',$comment->id)->get();
        if(count($commentLike) > 0) {
            $this->commentRepository->removeCommentLike($id, $user->id);
            return response()->json(['message' => 'Remove Comment like successfully']);
        }else{
            return response()->json(['message' => 'Can not Remove like the comment'],403);
        }
    }
    public function destroy($id)
    {
        $comment = $this->commentRepository->find($id);
        $user = Auth::user();
        if ($user->id == $comment->user_id) {
            $this->commentRepository->delete($comment);

            return response()->json(['message' => 'Comment deleted successfully']);
        } else {
            return response()->json(['message' => 'You are not authorized to delete this comment.'], 403);
        }
    }
}

