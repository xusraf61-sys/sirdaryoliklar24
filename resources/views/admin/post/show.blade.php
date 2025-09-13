@extends('layouts.adminLayout')

@section('title', 'Post Show')

@section('content')
    <div class="main-content">
        <section class="section">
            <h1 class="mb-4">📄 Post Show</h1>

            <div class="row">

                {{-- Title UZ --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-heading text-primary"></i> Title (UZ)</h6>
                        <p class="mt-2">{{ $post->title_uz }}</p>
                    </div>
                </div>

                {{-- Title RU --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-language text-success"></i> Title (RU)</h6>
                        <p class="mt-2">{{ $post->title_ru }}</p>
                    </div>
                </div>

                {{-- Slug --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-link text-info"></i> Slug</h6>
                        <p class="mt-2">{{ $post->slug }}</p>
                    </div>
                </div>

                {{-- Category --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-folder text-warning"></i> Category</h6>
                        <p class="mt-2">{{ $post->category->name_uz ?? 'No Category' }}</p>
                    </div>
                </div>

                {{-- Tags --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-tags text-danger"></i> Tags</h6>
                        <p class="mt-2">
                            @forelse($post->tags as $tag)
                                <span class="badge badge-info">{{ $tag->name_uz }}</span>
                            @empty
                                <span class="text-muted">No Tags</span>
                            @endforelse
                        </p>
                    </div>
                </div>

                {{-- Is Special --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-star text-warning"></i> Is Special</h6>
                        <p class="mt-2">{!! $post->is_special ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-secondary">No</span>' !!}</p>
                    </div>
                </div>

                {{-- Body UZ --}}
                <div class="col-md-6 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-align-left text-primary"></i> Body (UZ)</h6>
                        <div class="mt-2">{!! $post->body_uz !!}</div>
                    </div>
                </div>

                {{-- Body RU --}}
                <div class="col-md-6 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-align-left text-success"></i> Body (RU)</h6>
                        <div class="mt-2">{!! $post->body_ru !!}</div>
                    </div>
                </div>

                {{-- Meta Title --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-pen text-info"></i> Meta Title</h6>
                        <p class="mt-2">{{ $post->meta_title }}</p>
                    </div>
                </div>

                {{-- Meta Description --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-info-circle text-secondary"></i> Meta Description</h6>
                        <p class="mt-2">{{ $post->meta_description }}</p>
                    </div>
                </div>

                {{-- Meta Keywords --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-key text-danger"></i> Meta Keywords</h6>
                        <p class="mt-2">{{ $post->meta_keywords }}</p>
                    </div>
                </div>

                {{-- Image --}}
                <div class="col-md-12 mb-4">
                    <div class="card p-4 shadow-sm text-center">
                        <h6><i class="fas fa-image text-primary"></i> Image</h6>
                        @if ($post->image)
                            <div class="mb-2">
                                <img src="{{ asset('assets/admin/posts/'.$post->image) }}" width="150" class="rounded shadow">
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.posts.index') }}" class="btn btn-success"><i class="fas fa-arrow-left"></i> Back</a>

                <div>

                    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Rostdan ham ushbu postni o‘chirmoqchimisiz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
