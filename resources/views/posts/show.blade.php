@extends('layout')

@section('content')

<div class="card mb-3">
    <div class="card-body">
        <h2>{{ $post->title }}</h2>
        <p class="text-muted">By {{ $post->user->name }}</p>
        <p>{{ $post->content }}</p>

        @auth
        <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">Edit</a>

        <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
        @endauth
    </div>
</div>

<h4>Comments</h4>

@foreach($post->comments as $comment)
<div class="card mb-2">
    <div class="card-body">
        <b>{{ $comment->name ?? 'Anonymous' }}</b>  
        <p>{{ $comment->content }}</p>
    </div>
</div>
@endforeach

<h4 class="mt-4">Add Comment</h4>

<form method="POST" action="{{ route('comments.store', $post) }}">
    @csrf

    <div class="mb-3">
        <label>Name (optional)</label>
        <input name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email (optional)</label>
        <input name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Comment</label>
        <textarea name="content" class="form-control" rows="3" required></textarea>
    </div>

    <button class="btn btn-success">Post Comment</button>
</form>

@endsection