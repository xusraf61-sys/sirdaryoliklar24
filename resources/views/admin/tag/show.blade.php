@extends('layouts.adminLayout')

@section('title', 'Tag Show')

@section('content')
    <div class="main-content">
        <section class="section">
            <h1 class="mb-4">🏷️ Tag Show</h1>

            <div class="row">

                {{-- Name UZ --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-tag text-primary"></i> Name (UZ)</h6>
                        <p class="mt-2">{{ $tag->name_uz }}</p>
                    </div>
                </div>

                {{-- Name RU --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-language text-success"></i> Name (RU)</h6>
                        <p class="mt-2">{{ $tag->name_ru }}</p>
                    </div>
                </div>

                {{-- Slug --}}
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h6><i class="fas fa-link text-info"></i> Slug</h6>
                        <p class="mt-2">{{ $tag->slug }}</p>
                    </div>
                </div>

                {{-- Meta Title --}}


            </div>

            {{-- Buttons --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.tags.index') }}" class="btn btn-success">
                    <i class="fas fa-arrow-left"></i> Back
                </a>

                <div>
                    <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Rostdan ham ushbu tagni o‘chirmoqchimisiz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>

        </section>
    </div>
@endsection
