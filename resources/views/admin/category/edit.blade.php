@extends('layouts.adminLayout')
@section('title')
    Category edit
@endsection

@section('content')
    <div class="main-content">
        <section class="section">
            <h1>Category edit</h1>
            <div class="row">
                <div class="col-8">
                    <form action="{{ route('admin.categories.update',$category->id) }}" method="POST">
                        @method('PUT')
                        @csrf
                        <div class="card">
                            <div class="card-header">
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-success">Back</a>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name_uz">Category (uz)</label>
                                    <input type="text" class="form-control" name="name_uz" id="name_uz" value="{{ $category->name_uz }}">
                                    @error('name_uz') <i style="color: #ff0000;">{{ $message }}</i> @enderror
                                    <div class="form-group">
                                        <label for="name_ru">Category (ru)</label>
                                        <input type="text" class="form-control" name="name_ru" id="name_ru" value="{{ $category->name_ru }}">
                                        @error('name_ru') <i style="color: #ff0000;">{{ $message }}</i> @enderror
                                        <div class="form-group">
                                            <label for="meta_title">meta-title</label>
                                            <input type="text" class="form-control" name="meta_title" id="meta_title" value="{{ $category->meta_title }}">
                                            @error('meta_title') <i style="color: #ff0000;">{{ $message }}</i> @enderror
                                            <div class="form-group">
                                                <label for="meta_description">meta description</label>
                                                <input type="text" class="form-control" name="meta_description" id="meta_description" value="{{ $category->meta_description }}">
                                                @error('meta_description') <i style="color: #ff0000;">{{ $message }}</i> @enderror
                                                <div class="form-group">
                                                    <label for="meta_keywords">meta keywords</label>
                                                    <input type="text" class="form-control" name="meta_keywords" id="meta_keywords" value="{{ $category->meta_keywords }}">
                                                    @error('meta_keywords') <i style="color: #ff0000;">{{ $message }}</i> @enderror
                                                </div>

                                            </div>
                                            <div class="card-footer text-right">
                                                <button class="btn btn-primary mr-1" type="submit">Save</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

