<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\CssSelector\Node\FunctionNode;

class AuthController extends Controller
{
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
          'user' => $user,
         ]);
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

           $adminToken=$user->createToken('admin-token',['create','update','delete']);

        return response()->json(['user' => $user, 'token' => $adminToken],200);
    }

    public function logout(Request $request) {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    public function me(Request $request) {
         $user = $request->user();

            return response()->json([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'image' => $user->image,
                'posts_count' => $user->postsCount(),
                'comments_count' => $user->commentsCount(),
                'likes_count' => $user->likesCount(),
            ]);
    }

   public function update(Request $request, $id)
{


    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'sometimes|image|max:2048',
    ]);

    $user = User::findOrFail($id);

    $updateData = ['name' => $request->name];

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
        $updateData['image'] = asset('storage/' . $imagePath);
    }

    $user->update($updateData);

    return response()->json([
        'user' => $user,
        'message' => 'User updated successfully',
    ], 200);
}


}
