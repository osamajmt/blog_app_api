<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Http\Requests\StorecommentRequest;
use App\Http\Requests\UpdatecommentRequest;
use App\Models\post;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index($id)
    {
        //
         $post= Post::with(['comments' => function($query) {
                $query->with('user:id,name,image')
                      ->withCount('likes')
                      ->orderBy('created_at', 'desc');
            }])
            ->find($id);
         if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

    return response(['comments' => $post->comments], 200);
    }


    public function store(StorecommentRequest $request,$id)
    {
        $post=post::find($id);
        if(!$post){
        return response()->json(['message' => 'post not found'], 401);
        }
         if (!Auth::check()) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }
       $comment= comment::create([
        'body'=>$request['body'],
        'user_id'=>Auth::user()->id,
        'post_id'=>$post->id
        ]);
        return response()->json([
            'post'=>$comment,
            'message'=>'comment created'
        ],200);
    }

    public function show(comment $comment)
    {
        return response(['comment' => $comment], 200);
    }

    public function update(UpdatecommentRequest $request, $id)
    {
        //
         $comment=comment::find($id);
        if(!$comment){
        return response()->json(['message' => 'post not found'], 401);
        }
         if (!Auth::check()) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }
       $comment->update([
        'body'=>$request['body'],
        ]);
        return response()->json([
            'comment'=>$comment,
            'message'=>'comment created'
        ],200);
    }

    public function destroy(comment $comment)
    {
        //
             $comment->delete();
         return response([
            'messge'=>'comment deleted Succesfully'
        ],200);
    }
}
