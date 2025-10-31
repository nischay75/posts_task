<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all posts (draft + published)
        $posts = Post::latest()->paginate(5);
        return view('index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ✅ Validate Input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required',
        ]);

        // ✅ Create Post
        Post::create($validated);

        // ✅ Redirect to index page with success message
        return redirect()->route('index')->with('success', 'Post created successfully!');
    }
    /**
     * Display the specified resource.
     */
    // public function show(Post $post)
    // {
    //     if ($post->status === 'draft' && $post->user_id !== Auth::id()) {
    //         abort(403);
    //     }
    //     return view('show', compact('post'));
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('edit', compact('post'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'status' => 'required|in:draft,published',
        ]);

        $post = Post::findOrFail($id);
        $post->title = $request->title;
        $post->content = $request->content;
        $post->status = $request->status;
        $post->save();

        return redirect()->route('index')->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Find the post by ID
        $post = Post::findOrFail($id);

        // Delete the post
        $post->delete();

        // Redirect back to index page with success message
        return redirect()->route('index')->with('success', 'Post deleted successfully!');
    }
}
