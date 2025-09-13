@extends('layouts.adminLayout')

@section('title', 'Tags')

@section('content')
    <div class="main-content">
        <section class="section">

            <h1>Tags</h1>

            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Tags List</h4>
                    <a href="{{ route('admin.tags.create') }}" class="btn btn-success">
                        + Create New
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>Name (uz)</th>
                                <th>Name (ru)</th>
                                <th>Slug</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($tags as $tag)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><b>{{ $tag->name_uz }}</b></td>
                                    <td>{{ $tag->name_ru }}</td>
                                    <td><i>{{ $tag->slug }}</i></td>
                                    <td>
                                        <a href="{{ route('admin.tags.show', $tag->id) }}" class="btn btn-warning btn-sm">
                                            👁 Show
                                        </a>
                                        <a href="{{ route('admin.tags.edit', $tag->id) }}" class="btn btn-primary btn-sm">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('admin.tags.destroy', $tag->id) }}" class="d-inline" method="POST" onsubmit="return confirm('Rostdan ham ushbu tagni o‘chirmoqchimisiz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No tags found</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $tags->links() }}
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
