@extends('layouts.adminLayout')

@section('title')
    Categories - admin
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

        {{-- Page Title --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold text-dark mb-0">📂 Kategoriyalar ro'yxati</h1>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-success shadow px-4 py-2 rounded-pill">
                + Yangi qo'shish
            </a>
        </div>

        {{-- Categories Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-white py-3 d-flex justify-content-between align-items-center rounded-top">
                        <h5 class="mb-0 fw-bold">📑 Kategoriyalar</h5>
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill shadow-sm">
                            Jami: {{ $categories->count() }}
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col" style="width: 5%">#</th>
                                        <th scope="col" style="width: 20%">Ism (uz)</th>
                                        <th scope="col" style="width: 20%">Ism (ru)</th>
                                        <th scope="col" style="width: 25%">Slug</th>
                                        <th scope="col" class="text-center" style="width: 30%">Harakatlar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($categories as $category)
                                    <tr class="shadow-sm">
                                        <th scope="row" class="text-center fw-bold text-primary">{{ $loop->iteration }}</th>
                                        <td class="fw-semibold text-dark">{{ $category->name_uz }}</td>
                                        <td>{{ $category->name_ru }}</td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fs-6">
                                                {{ $category->slug }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('admin.categories.show', $category->id)}}" class="btn btn-warning btn-sm shadow-sm px-3">
                                                    👁 Ko'rsatish
                                                </a>
                                                <a href="{{ route('admin.categories.edit', $category->id)}}" class="btn btn-primary btn-sm shadow-sm px-3">
                                                    ✏️ Tahrirlash
                                                </a>
                                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                                      onsubmit="return confirm('O\'chirishni hohlaysizmi?')" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm px-3">
                                                        🗑 O'chirish
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i>Kategoriyalar topilmadi</i>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="p-3 d-flex justify-content-center">
                            {{ $categors->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>
@endsection
