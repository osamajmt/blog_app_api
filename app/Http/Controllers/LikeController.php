<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function likePost(Post $post)
    {
        $alreadyLiked = $post->likes()->where('user_id', auth()->id())->exists();
        if($alreadyLiked){
        return response()->json(['message' => 'Post already liked by you']);
        }

        $post->likes()->create([
            'user_id' => auth()->id(),
        ]);
        return response()->json(['message' => 'Post liked']);

    }

    public function unlikePost(Post $post)
    {
        $post->likes()->where('user_id', auth()->id())->delete();

        return response()->json(['message' => 'Post unliked']);
    }

    public function likeComment(Comment $comment)
    {
        $liked=$comment->likes()->where('user_id', auth()->id())->exists();
        if($liked){
         return response()->json(['message' => 'comment already liked by you']);

        }
          $comment->likes()->create([
          'user_id' => auth()->id(),]);
        return response()->json(['message' => 'Comment liked']);
    }

    public function unlikeComment(Comment $comment)
    {
        $comment->likes()->where('user_id', auth()->id())->delete();

        return response()->json(['message' => 'Comment unliked']);
    }
}
