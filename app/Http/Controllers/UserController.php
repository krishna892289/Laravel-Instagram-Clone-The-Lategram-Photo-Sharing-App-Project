<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Follow;
use App\Models\Like;
use App\Models\Post;
use App\Models\Story;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
public function search(Request $request){
    $input = '%'.$request->input.'%';

    $user = User::where('name', 'like', $input)->get();

    return response()->json($user);

}

public function dashboard()
{
    $posts = Post::with(['user.posts', 'user.followers', 'user.followings'])->withCount('likes')->inRandomOrder()->get();
    $user = Auth::user();
    $time = Carbon::now()->subHours(24);

    $my_followings = Follow::where('user_id', $user->id)->get();

    $following_ids = [];
    foreach ($my_followings as $followings) {
        $following_ids[] = $followings->following_to_user_id;
    }

    $stories = Story::with('user')->whereIn('user_id', $following_ids)->where('created_at', '>=', $time)->latest()->get();

    $stories_thumbnail = $stories->groupBy('user_id')->map(function ($user_stories) {
        return $user_stories->first();
    });

    $my_story_thumbnail = Story::where('user_id', $user->id)->where('created_at', '>=', $time)->latest()->first();
    $my_stories = Story::with('user')->where('user_id', $user->id)->where('created_at', '>=', $time)->latest()->get();

    $suggestions = User::whereNotIn('id', $following_ids)->inRandomOrder()->get();


    return view('users.dashboard', compact('stories', 'posts', 'user', 'my_story_thumbnail', 'stories_thumbnail', 'my_stories', 'suggestions'));
}

    public function profile(){
        $posts =  Post::where('user_id', Auth::user()->id)->get();
        $followings = Follow::with('following')->where('user_id', Auth::user()->id)->get();
        $followers = Follow::with('user')->where('following_to_user_id', Auth::user()->id)->get();
        // dd($followings);
        return view('users.profile' , compact('posts', 'followings', 'followers'));
    }

    public function posts_submit(Request $request){
        $validated = Validator::make($request->all(), [
            'file' => 'required',
            'text' => 'nullable',
        ]);
        if($validated->fails()){
            return back()->withErrors($validated);
        }
        $data = [
            'user_id' => Auth::user()->id,
            'description' => $request->description
        ];
        if($request->hasFile('file')){
            $filename = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('posts'), $filename);
            $data['post'] = $filename;
        }
        // dd($data);
        $posts = Post::create($data);

        if($posts){
            return redirect()->route('dashboard')->with('success', 'post created successfully');
        }
    }

    public function like(Request $request){
        $user_id =  Auth::user()->id;
        $post_id = $request->post_id;

        $like = Like::where('user_id', $user_id)->where('post_id', $post_id)->first();
        if($like){
            $like->delete();
             return response()->json('disliked');
        }else{
            Like::create([
                'user_id' => $user_id,
                'post_id' => $post_id
            ]);
         return response()->json('liked');
        }
    }
    public function follow(Request $request){
        $user_id =  Auth::user()->id;
        $following = $request->user_id;
        $follow = Follow::where('user_id', $user_id)->where('following_to_user_id', $following)->first();
        if($follow){
            $follow->delete();
            return response()->json('unfollow');
        }else{
            Follow::create([
                'user_id' => $user_id,
                'following_to_user_id' => $following
            ]);
         return response()->json('follow');
        }
    }

    public function remove_follower(Request $request){
        $follower_user_id = $request->follower_user_id;
        Follow::where('following_to_user_id', Auth::user()->id)->where('user_id', $follower_user_id)->delete();
        return response()->json([
            'Follower Removed'
        ]);
    }

    public function story_submit(Request $request){
        $validated = Validator::make($request->all(), [
            'file' => 'required',
        ]);
        if($validated->fails()){
            return back()->withErrors($validated);
        }
        $data = [
            'user_id' => Auth::user()->id,
        ];
        if($request->hasFile('file')){
            $filename = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('stories'), $filename);
            $data['story'] = $filename;
        }
        // dd($data);
        $story = Story::create($data);

        if($story){
            return redirect()->route('dashboard')->with('success', 'Story Added successfully');
        }
    }

    public function single_post(Request $request){
       $post = Post::where('id', $request->post_id)->first();
       return view('users.profile', compact('post'));
    }

    public function post_delete(Request $request){
        $post = Post::where('id', $request->post_id)->delete();
        if($post){
            return redirect()->route('profile')->with('success', 'post deleted successfully');
        }
    }
    public function story_delete(Request $request){
        $story = Story::where('id', $request->story_id)->delete();
        if($story){
            return response()->json(['ok the story deleted']);
        }
    }

        public function edit_posts_submit(Request $request){
        $validated = Validator::make($request->all(), [
            'file' => 'nullable',
            'text' => 'nullable',
        ]);
        if($validated->fails()){
            return back()->withErrors($validated);
        }
        $data = [
            'user_id' => Auth::user()->id,
            'description' => $request->description
        ];
        if($request->hasFile('file')){
            $filename = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('posts'), $filename);
            $data['post'] = $filename;
        }
        // dd($data);
        $posts = Post::where('id', $request->post_id)->update($data);

        if($posts){
            return redirect()->route('dashboard')->with('success', 'post updated successfully');
        }
    }
        public function edit_storys_submit(Request $request){
        $validated = Validator::make($request->all(), [
            'file' => 'nullable',
        ]);
        if($validated->fails()){
            return back()->withErrors($validated);
        }
        $data = ['user_id' => Auth::user()->id ];
        if($request->hasFile('image')){
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('stories'), $filename);
            $data['story'] = $filename;
        }
        // dd($data);
        $stories = Story::where('id', $request->story_id)->update($data);

        if($stories){
            return response()->json(['story changed']);
        }
    }



    public function add_comment(Request $request){
         $validated = Validator::make($request->all(), [
            'post_id' => 'required',
            'comment' => 'required|string|max:200',
        ]);
        if($validated->fails()){
            return response()->json('error occured');
        }
        $data = [
            'user_id' => Auth::user()->id,
            'post_id' => $request->post_id,
            'comment' => $request->comment,
        ];
        $comment = Comment::create($data);

        if($comment){
            return response()->json([
                'message' => 'comment added successfully',
                'comment' => $request->comment,
                'comment_by' => Auth::user()
            ]);
        }

    }

    public function show_comments(Request $request){
        $comments = Comment::with('users')->where('post_id', $request->post_id)->orderByDesc('id')->get();
        return response()->json($comments);
    }

    public function update_photo(Request $request){
        if($request->hasFile('image')){
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('profiles'), $filename);
            $data['image'] = $filename;
        }

        $user = User::where('id', Auth::user()->id)->update($data);
       if($user){
         return redirect()->route('profile')->with('success', 'Profile image updated');
       }
    }
    public function remove_profile_photo(){
    $user = User::where('id', Auth::user()->id)->update(['image' => 'no_image.png']);
       if($user){
         return redirect()->route('profile')->with('success', 'Profile image updated');
       }
    }

    public function change_password(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required|confirmed'
        ]);

        if ($validated->fails()) {
            return redirect()->route('profile')->withErrors($validated);
        }

        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            return redirect()->route('profile')->withErrors(['old_password' => 'Old password is incorrect']);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('profile')->with('success', 'Password Changed Successfully');
    }

    public function update_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|min:2',
            'username' => 'nullable|unique:users,username,' . Auth::user()->id,
            'email' => 'nullable|email|unique:users,email,' . Auth::user()->id,
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['name', 'username', 'email']);
        $data = array_filter($data, function ($value) {
            return !is_null($value);
        });

        User::where('id', Auth::user()->id)->update($data);

        return back()->with('success', 'Profile updated successfully!');
    }

}
