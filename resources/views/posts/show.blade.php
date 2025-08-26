@extends('layout.app')

@section('title', $post->title . ' - Laravel Blog')

@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="card-title">{{ $post->title }}</h1>
        <p class="post-meta mb-4">
            By {{ $post->user->name }} • {{ $post->created_at->format('M j, Y \a\t g:i A') }}
        </p>
        
        <div class="post-content">
            {!! nl2br(e($post->content)) !!}
        </div>
        
        @auth
            @if(Auth::id() === $post->user_id)
                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit Post</a>
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Are you sure you want to delete this post?')">
                            Delete Post
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">← Back to All Posts</a>
</div>
@endsection