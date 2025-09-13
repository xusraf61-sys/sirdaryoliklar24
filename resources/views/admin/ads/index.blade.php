@extends('layouts.adminLayout')

@section('title')
    Ads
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
            <a href="{{ route('admin.ads.create') }}" class="btn btn-success shadow px-4 py-2 rounded-pill">
                + Yangi qo'shish
            </a>
        </div>

        {{-- Categories Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card shadow border-0 rounded-4">


                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Image (top)</th>
                                        <th scope="col">Image (up)</th>
                                        <th scope="col">Slug</th>
                                        <th scope="col" class="text-center" >Harakatlar</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr >
                                        <th scope="row" class="text-center fw-bold text-primary">
                                            <img src="{{ $category->image_top}}" alt="">
                                        </th>
                                        <th scope="row" class="text-center fw-bold text-primary">
                                            <img src="{{ $category->image_up}}" alt="">
                                        </th>


                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('admin.ads.show', $ad->id)}}" class="btn btn-warning btn-sm shadow-sm px-3">
                                                    👁 Ko'rsatish
                                                </a>
                                                <a href="{{ route('admin.ads.edit', $ad->id)}}" class="btn btn-primary btn-sm shadow-sm px-3">
                                                    ✏️ Tahrirlash
                                                </a>
                                                <form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST"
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

                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i>Reklama topilmadi</i>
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
