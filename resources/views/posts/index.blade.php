@extends('layout')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Blog Posts</h2>
    @auth
      <a href="{{ route('posts.create') }}" class="btn btn-primary">+ New Post</a>
    @endauth
</div>

@foreach($post as $posts)
<div class="card mb-3">
    <div class="card-body">
        <h3>
            <a href="{{ route('posts.show', $posts) }}">{{ $posts->title }}</a>
        </h3>
        <p class="text-muted">By {{ $posts->user->name }}</p>
        <p>{{ Str::limit($posts->content, 120) }}</p>
    </div>
</div>
@endforeach

<div>
  {{ $post->links() }}
</div>

@endsection