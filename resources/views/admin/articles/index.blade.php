@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Daftar Berita</h1>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">Tambah Artikel</a>
    </div>

    @include('admin.partials.alerts')

    <div class="card shadow mb-4">
        <div class="card-body">
            @forelse($articles as $article)
                <div class="card mb-3 border">
                    <div class="card-body">
                        <div class="row align-items-start">
                            <!-- Thumbnail -->
                            <div class="col-md-2 mb-3 mb-md-0">
                                @if($article->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($article->featured_image))
                                    <img src="{{ asset('storage/' . $article->featured_image) }}" 
                                         alt="{{ $article->title }}" 
                                         class="img-fluid rounded"
                                         style="width: 100%; height: 120px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 100%; height: 120px;">
                                        <small class="text-muted">No Image</small>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="col-md-7">
                                <h5 class="card-title mb-2">{{ $article->title }}</h5>
                                
                                <p class="card-text small text-muted mb-2">
                                    <strong>Kategori:</strong> {{ $article->category->name ?? '-' }}
                                </p>

                                <p class="card-text small text-muted mb-2">
                                    <strong>Penulis:</strong> {{ $article->author->name ?? '-' }}
                                    @if($article->author->profile?->phone)
                                        <br><strong>Telepon:</strong> {{ $article->author->profile->phone }}
                                    @endif
                                </p>

                                @if($article->author->profile?->bio)
                                    <p class="card-text small text-muted mb-2">
                                        <strong>Bio:</strong> {{ Str::limit($article->author->profile->bio, 100) }}
                                    </p>
                                @endif

                                <p class="card-text small text-muted mb-0">
                                    <strong>Publikasi:</strong> 
                                    {{ $article->published_at ? $article->published_at->format('d M Y') : '<span class="badge bg-warning">Draft</span>' }}
                                </p>
                            </div>

                            <!-- Actions -->
                            <div class="col-md-3 text-end">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning mb-2">Edit</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus berita ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info mb-0">
                    Belum ada berita. <a href="{{ route('admin.articles.create') }}">Buat artikel baru</a>
                </div>
            @endforelse

            <div class="mt-4">
                {{ $articles->links() }}
            </div>
        </div>
    </div>
@endsection
