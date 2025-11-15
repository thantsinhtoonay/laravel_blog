@extends('layouts.app')

@section('content')
    <div class="container">
       <form method="POST">
            @csrf

            <div class="mb-3">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" placeholder="{{ $article['title'] }}">
            </div>
            <div class="mb-3">
                <label for="body">Body</label>
                <textarea name="body" class="form-control">{{ $article['body'] }}</textarea>
            </div>
            <div class="mb-3">
                <label for="category_id">Category</label>
                <select name="category_id" class="form-control">
                    @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary">Update</button>
       </form>
    </div>
@endsection