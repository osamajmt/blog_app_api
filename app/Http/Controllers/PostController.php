<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Http\Requests\StorepostRequest;
use App\Http\Requests\UpdatepostRequest;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
   
    public function index()
    {

        return response(
        ['posts'=>post::orderBy('created_at','desc')
        ->with('user:id,name,image')
        ->withCount('comments','likes')
        ->with('likes',function($like){
            return $like->where("user_id",Auth()->user()->id)->select('id','likeable_id','likeable_type','user_id')->get();
        })->get()]
        ,200
        );
    }
    public function userPosts($id)
    {

         $user= user::with(['posts' => function($query) {
                $query->with('user:id,name,image')
                      ->withCount('likes')
                      ->orderBy('created_at', 'desc');
            }])
            ->find($id);
         if (!$user) {
            return response()->json(['message' => 'user not found'], 404);
        }
        return response(['posts' => $user->posts], 200);
    }

    public function create()
    {
        //
    }

    public function store(StorepostRequest $request)
    {

         if (!Auth::check()) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }
     $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
    }
    $image=asset('storage/' . $imagePath);
       $post= post::create([
        'body'=>$request['body'],
        'user_id'=>Auth::user()->id,
        'image'=> $image,
        ]);
        return response()->json([
            'post'=>$post,
            'messge'=>'post created',
            'image_url' => $imagePath ? asset('storage/' . $imagePath) : null,
        ],200);
    }

    public function show(post $post)
    {

         return response()->json([
                'id' => $post->id,
                'body' => $post->name,
                'user_id' => Auth::user()->id,
                'image' => $post->image,
                'comments_count' => $post->commentsCount(),
                'likes_count' => $post->likesCount(),
            ]);
    }



    public function update(UpdatepostRequest $request, post $post)
     {


    $request->validate([
        'body' => 'required|string|max:255',
        'image' => 'sometimes|image|max:2048',
    ]);

    $updateData = ['body' => $request->body];

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
        $updateData['image'] = asset('storage/' . $imagePath);
    }

    $post->update($updateData);
    return response()->json([
        'post' => $post,
        'message' => 'post updated successfully',
    ], 200);

    }


    public function destroy(post $post)
    {
        //
        $post->delete();
         return response([
            'messge'=>'post deleted Succesfully'
        ],200);
    }
}
