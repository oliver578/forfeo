<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::query()
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }
    
    public function create()
    {
        $categories = Category::all();
        $types = ['Actualité', 'Galérie'];
        return view('admin.posts.create', compact('categories', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);
        
        $post = new Post();
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->category_id = $request->input('category_id');
        $post->type = 'actualité';
        $post->save();
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 's3');
            $post->image = $imagePath;
            $post->save();
        }

        return redirect()->route('dashboard.posts.index')->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        $types = ['Actualité', 'Galérie'];
        return view('admin.posts.edit', compact('post', 'categories', 'types'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->category_id = $request->input('category_id');
        $post->type = 'actualité';
        $post->save();
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('s3')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('posts', 's3');
            $post->image = $imagePath;
            $post->save();
        }

        return redirect()->route('dashboard.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('dashboard.posts.index')->with('success', 'Post deleted successfully.');
    }
}
