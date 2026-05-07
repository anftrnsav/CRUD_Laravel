@extends('layouts.app')

@section('content')
    <div class="container mt-5">

        <h1>Create Post</h1>

        <form method="POST" action="{{ route('posts.store') }}">

            @csrf

            <div class="mb-3">
                <label class="form-label">Title</label>

                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>

                <textarea name="content" class="form-control" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Submit
            </button>

        </form>

    </div>
@endsection