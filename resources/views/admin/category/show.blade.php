@extends('layouts.adminLayout')

@section('title')
    Category - Show
@endsection

@section('content')
    <div class="main-content">
        <section class="section">
            <h1 class="mb-4">Category Show</h1>

            <div class="container mt-4">
                <div class="row">
                    @php
                        $items = [
                            'Name (UZ)' => $category->name_uz,
                            'Name (RU)' => $category->name_ru,
                            'Slug' => $category->slug,
                            'Meta Title' => $category->meta_title,
                            'Meta Description' => $category->meta_description,
                            'Meta Keywords' => $category->meta_keywords,
                        ];
                    @endphp

                    @foreach($items as $label => $value)
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100" style="border-radius: 12px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-3" style="font-size: 18px; font-weight: 600;">
                                        {{ $label }}
                                    </h5>
                                    <p class="card-text" style="font-size: 16px; color: #555;">
                                        {{ $value }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-right mt-4">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-success btn-lg px-4">Back</a>
                </div>
            </div>
        </section>
    </div>
@endsection
