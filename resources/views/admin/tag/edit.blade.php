@extends('layouts.adminLayout')

@section('title', 'Edit Tag')

@section('content')
    <div class="main-content">
        <section class="section">
            <h1 class="mb-4"><i class="fas fa-edit"></i> Edit Tag</h1>

            <div class="card p-4 shadow-sm">
                <form action="{{ route('admin.tags.update', $tag->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="name_uz">Name (UZ)</label>
                        <input type="text" name="name_uz" id="name_uz" value="{{ old('name_uz', $tag->name_uz) }}" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="name_ru">Name (RU)</label>
                        <input type="text" name="name_ru" id="name_ru" value="{{ old('name_ru', $tag->name_ru) }}" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="slug">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $tag->slug) }}" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
