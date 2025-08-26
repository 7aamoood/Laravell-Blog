<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // READ 
    public function index(Request $request)
    {
        $query = Post::with('user')->latest();
        
        
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
        }
        
       
        if ($request->has('author') && $request->author != '') {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->author . '%');
            });
        }
        
        $posts = $query->paginate(10);
        return view('posts.index', compact('posts'));
    }

    // READ - Display specific post
    public function show(Post $post)
    {
        $post->load('user');
        return view('posts.show', compact('post'));
    }

    // create form
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to create posts.');
        }
        return view('posts.create');
    }

    // CREATE new post
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to create posts.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
           
            //'status' => 'required|in:draft,published'
        ]);

       

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
          
            'status' => $request->status ?? 'published',
            'user_id' => Auth::id(),
        ]);

        return redirect('/posts')->with('success', 'Post created successfully!');
    }

    // UPDATE 
    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'You can only edit your own posts.');
        }

        return view('posts.edit', compact('post'));
    }

  //  UPDATE 
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'You can only update your own posts.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            
        ]);

        $imagePath = $post->image;
        if ($request->hasFile('image')) {
            
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            
        ]);

        return redirect('/posts')->with('success', 'Post updated successfully!');
    }

    // DELETE
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'You can only delete your own posts.');
        }

   
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect('/posts')->with('success', 'Post deleted successfully!');
    }

    

   
}