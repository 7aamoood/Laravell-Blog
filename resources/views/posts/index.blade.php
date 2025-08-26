@extends('layout.app')

@section('title', 'All Posts - Laravel Blog')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Latest Posts</h1>
    @auth
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Create New Post</a>
    @endauth
</div>

@if($posts->count() > 0)
    @foreach($posts as $post)
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">
                    <a href="{{ route('posts.show', $post) }}" class="text-decoration-none">
                        {{ $post->title }}
                    </a>
                </h5>
                <p class="post-meta">
                    By {{ $post->user->name }} • {{ $post->created_at->format('M j, Y') }}
                </p>
                <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-primary btn-sm">Read More</a>
                    
                    @auth
                        @if(Auth::id() === $post->user_id)
                            <div>
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('Are you sure you want to delete this post?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-center">
        {{ $posts->links() }}
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <h4>No posts available</h4>
            <p class="text-muted">Be the first to create a post!</p>
            @auth
                <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Your First Post</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Login to Create a Post</a>
            @endauth
        </div>
    </div>
@endif
@endsection