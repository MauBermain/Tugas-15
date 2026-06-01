@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Ubah Artikel Berita</h1>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @include('admin.partials.alerts')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <select name="tags[]" class="form-control" multiple>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" @selected($article->tags->contains($tag->id))>{{ $tag->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tahan CTRL untuk memilih lebih dari satu tag</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan</label>
                    <input type="text" name="excerpt" class="form-control" value="{{ old('excerpt', $article->excerpt) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Sampul</label>
                    @if($article->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($article->featured_image))
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" style="max-width: 200px; max-height: 150px;">
                            <p class="text-muted small">Gambar saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="featured_image" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPEG, PNG, JPG, GIF. Ukuran maksimal 2MB. Kosongkan jika tidak ingin mengubah.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="body" class="form-control" rows="6" required>{{ old('body', $article->body) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Publikasi</label>
                    <input type="date" name="published_at" class="form-control" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}">
                </div>

                <button class="btn btn-primary">Perbarui</button>
            </form>
        </div>
    </div>
@endsection
