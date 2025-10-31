@extends('layout')

@section('content')
<div class="card mt-5">
    <h2 class="card-header">Edit Post</h2>
    <div class="card-body">

        <a href="{{ route('index') }}" class="btn btn-primary btn-sm mb-3">← Back</a>

        <form action="{{ route('update', $post->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label"><strong>Title:</strong></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}">
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Content:</strong></label>
                <textarea name="content" class="form-control" rows="5">{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Status:</strong></label>
                <select name="status" class="form-select">
                    <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>Published</option>
                </select>
                @error('status')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Update</button>
        </form>

    </div>
</div>
@endsection