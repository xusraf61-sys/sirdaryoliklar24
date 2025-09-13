@extends('layouts.adminLayout')
@section('css')
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/46.0.2/ckeditor5.css" />
@endsection

@section('title')
    Create Post
@endsection

@section('content')
    <div class="main-content">
        <section class="section">
            <h1 class="mb-4">📝 Create New Post</h1>

            <form action="{{ route('admin.post.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title_uz" class="form-label">Title (Uzbek)</label>
                    <input type="text" name="title_uz" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="title_ru" class="form-label">Title (Russian)</label>
                    <input type="text" name="title_ru" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="body_uz">Body (Uzbek)</label>
                    <textarea type="text" name="body_uz" id="body_uz" class="form-control" value="{{ old('body_uz') }}"></textarea>
                </div>

                <div class="mb-3">
                    <label for="body_ru">Body (Russia)</label>
                    <textarea type="text" name="body_ru" id="body_ru" class="form-control" value="{{ old('body_ru') }}"></textarea>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select class="form-control" name="category_id">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name_uz }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-group">
                    <label>Tags</label>
                    <select class="form-control h-50" multiple name="tags[]">
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name_uz }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control">
                </div>

                <div class="form-group">
                    <div class="control-label">Special Post</div>
                    <label class="custom-switch mt-2">
                        <input type="checkbox" name="special" class="custom-switch-input" value="1">
                        <span class="custom-switch-indicator"></span>
                    </label>
                </div>

                <button type="submit" class="btn btn-success px-4">✅ Create</button>
            </form>
        </section>
    </div>
@endsection

@section('js')
    <script src="https://cdn.ckeditor.com/ckeditor5/46.0.2/ckeditor5.umd.js"></script>
    <script>
        const {
            ClassicEditor,
            Essentials,
            Bold,
            Italic,
            Font,
            Paragraph
        } = CKEDITOR;

        ClassicEditor
            .create( document.querySelector( '#body_uz' ), {
                licenseKey: 'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE3NTc1NDg3OTksImp0aSI6IjhkN2NlODM1LWJhNjItNDAzZC04NzVhLTVmZmNhYzY4YWUzNSIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiLCJzaCJdLCJ3aGl0ZUxhYmVsIjp0cnVlLCJsaWNlbnNlVHlwZSI6InRyaWFsIiwiZmVhdHVyZXMiOlsiKiJdLCJ2YyI6IjkxYjhiNTgxIn0.oUKzFxv-tokeQ5kPPpqOFdLvnW5pyefFaaqlc-7ChEkvsf1N2i5l6yI32daniyIiEKXkXZPRF0NnDxSjNklSGw',
                plugins: [ Essentials, Bold, Italic, Font, Paragraph ],
                toolbar: [
                    'undo', 'redo', '|', 'bold', 'italic', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                ]
            } )
            .then( /* ... */ )
            .catch( /* ... */ );

        ClassicEditor
            .create( document.querySelector( '#body_ru' ), {
                licenseKey: 'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE3NTc1NDg3OTksImp0aSI6IjhkN2NlODM1LWJhNjItNDAzZC04NzVhLTVmZmNhYzY4YWUzNSIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiLCJzaCJdLCJ3aGl0ZUxhYmVsIjp0cnVlLCJsaWNlbnNlVHlwZSI6InRyaWFsIiwiZmVhdHVyZXMiOlsiKiJdLCJ2YyI6IjkxYjhiNTgxIn0.oUKzFxv-tokeQ5kPPpqOFdLvnW5pyefFaaqlc-7ChEkvsf1N2i5l6yI32daniyIiEKXkXZPRF0NnDxSjNklSGw',
                plugins: [ Essentials, Bold, Italic, Font, Paragraph ],
                toolbar: [
                    'undo', 'redo', '|', 'bold', 'italic', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                ]
            } )
            .then( /* ... */ )
            .catch( /* ... */ );

    </script>
@endsection
