<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'likes', 'savedBy', 'pinnedBy', 'comments.user'])
                     ->latest()
                     ->get();
        return view('home', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'body'  => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120'
        ]);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('posts', 'public')
            : null;

        auth()->user()->posts()->create([
            'body'  => $request->body,
            'image' => $path
        ]);

        return back()->with('success', 'Posted successfully!');
    }

    // FINAL DELETE — BY ID, WORKS 100% NO ERROR
    public function deleteById($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return back()->with('error', 'Post not found');
        }

        if (auth()->id() !== $post->user_id) {
            return back()->with('error', 'You can only delete your own posts');
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('success', 'Post deleted successfully!');
    }

    public function like(Post $post)
    {
        auth()->user()->likes()->toggle($post->id);
        return back();
    }

    public function save(Post $post)
    {
        auth()->user()->savedPosts()->toggle($post->id);
        return back();
    }

    public function pin(Post $post)
    {
        $user = auth()->user();

        if ($user->pinnedPost()->where('post_id', $post->id)->exists()) {
            $user->pinnedPost()->detach($post->id);
        } else {
            $user->pinnedPost()->detach();
            $user->pinnedPost()->attach($post->id);
        }
        return back();
    }

    public function comment(Request $request, Post $post)
    {
        $request->validate(['body' => 'required|string|max:500']);

        $post->comments()->create([
            'user_id' => auth()->id(),
            'body'    => $request->body
        ]);

        return back()->with('success', 'Comment added!');
    }
}