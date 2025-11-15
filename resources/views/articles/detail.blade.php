@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card mb-2">
            <div class="card-body">
                <h5 class="card-title">{{ $article->title }}</h5>
                <div class="card-subtitle mb-2 small text-muted">
                    {{ $article->created_at->diffForHumans() }},
                    Category: <b>{{ $article->category['name'] }}</b>
                </div>
                <p class="card-text">{{ $article->body }}</p>
                <a href="{{ url("/articles/edit/$article->id") }}" class="btn btn-primary">Edit</a>
                <a href="{{ url("/articles/delete/$article->id") }}" class="btn btn-danger">Delete</a>
            </div>
        </div>

        <ul class="list-group">
            <li class="list-group-item active">
                <b>Comments ({{ count($article->comments) }})</b>
            </li>
            @foreach ($article->comments as $comment)
                <li class="list-group-item">
                    <a href="{{ url("/comments/delete/$comment->id") }}" class="btn-close float-end"></a>
                    {{ $comment->content }}
                    <div class="small mt-2">
                        By <b>{{ $comment->user->name }}</b>,
                        {{ $comment->created_at->diffForHumans() }}
                    </div>
                </li>
            @endforeach
        </ul>

        @auth
            <form method="POST" action="{{ url('/comments/add') }}">
                @csrf
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                <textarea name="content" placeholder="New Comment"" class="form-control mb-2"></textarea>
                <input type="submit" value="Add Comment" class="btn btn-secondary">
            </form>
        @endauth
    </div>
@endsection