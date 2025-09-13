@extends('layouts.adminLayout')

@section('title')
    Edit Post
@endsection

@section('content')
    <div class="main-content">
        <section class="section">
            <h1 class="mb-4">✏️ Edit Post</h1>

            <form action="{{ route('admin.post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title_uz" class="form-label">Title (Uzbek)</label>
                    <input type="text" name="title_uz" value="{{ $post->title_uz }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="title_ru" class="form-label">Title (Russian)</label>
                    <input type="text" name="title_ru" value="{{ $post->title_ru }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="body_uz" class="form-label">Body (Uzbek)</label>
                    <textarea name="body_uz" class="form-control" rows="4" required>{{ $post->body_uz }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="body_ru" class="form-label">Body (Russian)</label>
                    <textarea name="body_ru" class="form-control" rows="4" required>{{ $post->body_ru }}</textarea>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select class="form-control" name="category_id">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name_uz }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    @if ($post->image)
                        <div class="mb-2">
                            <img src="{{ asset('assets/admin/posts/'.$post->image) }}" width="150" class="rounded shadow">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-group">
                    <label>Tags</label>
                    <select class="form-control h-50" multiple name="tags[]">
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}"
                                {{ $post->tags->contains($tag->id) ? 'selected' : '' }}>
                                {{ $tag->name_uz }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $post->meta_title }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="2">{{ $post->meta_description }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ $post->meta_keywords }}" class="form-control">
                </div>

                <div class="form-group">
                    <div class="control-label">Special Post</div>
                    <label class="custom-switch mt-2">
                        <input type="checkbox" name="special" class="custom-switch-input" value="1"
                            {{ $post->special ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary px-4">💾 Update</button>
            </form>
        </section>
    </div>
@endsection
