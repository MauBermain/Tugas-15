@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Tambah Artikel Berita</h1>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @include('admin.partials.alerts')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <select name="tags[]" class="form-control" multiple>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tahan CTRL untuk memilih lebih dari satu tag</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan</label>
                    <input type="text" name="excerpt" class="form-control" value="{{ old('excerpt') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Sampul</label>
                    <input type="file" name="featured_image" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPEG, PNG, JPG, GIF. Ukuran maksimal 2MB</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="body" class="form-control" rows="6" required>{{ old('body') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Publikasi</label>
                    <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}">
                </div>

                <button class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
@endsection
