@extends('layouts.adminLayout')

@section('title')
    Posts - Admin
@endsection

@section('content')
    <div class="main-content">
        <section class="section">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-lg px-4 py-3 mb-4" role="alert">
                    <strong>✅ Success!</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            {{-- Page Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="display-5 fw-bold text-dark">Posts</h1>
                <a href="{{ route('admin.post.create') }}" class="btn btn-success btn-lg shadow px-4">
                    + Create New
                </a>
            </div>

            {{-- Posts Table --}}
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Posts List</h5>
                    <span class="badge bg-light text-dark px-3 py-2">
                    Total: {{ $posts->total() }}
                </span>
                </div>

                <div class="card-body p-4">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="bg-secondary text-white">
                        <tr>
                            <th>#</th>
                            <th>Title (uz)</th>
                            <th>Title (ru)</th>
                            <th>Body (uz)</th>
                            <th>Body (ru)</th>
                            <th>Category</th>
                            <th class="text-center">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td>{{ $post->title_uz }}</td>
                                <td>{{ $post->title_ru }}</td>
                                <td>{!! $post->body_uz !!}</td>
                                <td>{!! $post->body_ru !!}</td>
                                <td>
                                <span class="badge text-dark px-3 py-2">
                                   {{ $post->category?->name_uz ?? 'Kategoriya biriktirilmagan' }}

                                </span>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.post.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                        <a href="{{ route('admin.post.show', $post->id) }}" class="btn btn-warning btn-sm me-1">👁 Show</a>
                                        <a href="{{ route('admin.post.edit', $post->id) }}" class="btn btn-primary btn-sm me-1">✏️ Edit</a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">🗑 Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i>No posts found</i>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
