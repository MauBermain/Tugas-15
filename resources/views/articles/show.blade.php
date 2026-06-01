@extends('layouts.app')

@section('content')
<div class="container py-5">
    <article class="mx-auto" style="max-width: 800px;">
        <!-- Header -->
        <header class="mb-5">
            <h1 class="mb-3 display-5 fw-bold">{{ $article->title }}</h1>
            
            <div class="d-flex gap-3 mb-4 flex-wrap align-items-center">
                <span class="badge bg-primary">{{ $article->category->name }}</span>
                @foreach($article->tags as $tag)
                    <span class="badge bg-secondary">{{ $tag->name }}</span>
                @endforeach
            </div>

            <div class="text-muted small">
                <p class="mb-0">
                    Oleh <strong>{{ $article->author->name }}</strong> 
                    | {{ $article->published_at->format('d M Y') }}
                </p>
            </div>
        </header>

        <!-- Featured Image -->
        @if($article->featured_image)
            <div class="mb-5">
                <img 
                    src="{{ asset('storage/' . $article->featured_image) }}" 
                    alt="{{ $article->title }}" 
                    class="img-fluid rounded"
                    style="width: 100%; max-height: 500px; object-fit: cover;"
                >
            </div>
        @endif

        <!-- Article Content -->
        <section class="mb-5">
            <div class="article-body lh-lg">
                {!! nl2br(e($article->body)) !!}
            </div>
        </section>

        <!-- Author Profile -->
        <hr class="my-5">
        <section class="author-profile">
            <h3 class="mb-4">Tentang Penulis</h3>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-2">{{ $article->author->name }}</h5>
                    
                    @if($article->author->profile)
                        @if($article->author->profile->phone)
                            <p class="card-text mb-2">
                                <strong>Telepon:</strong> 
                                <a href="tel:{{ $article->author->profile->phone }}">
                                    {{ $article->author->profile->phone }}
                                </a>
                            </p>
                        @endif

                        @if($article->author->profile->bio)
                            <p class="card-text">
                                <strong>Biografi:</strong><br>
                                {{ $article->author->profile->bio }}
                            </p>
                        @endif

                        @if($article->author->profile->website)
                            <p class="card-text">
                                <strong>Website:</strong> 
                                <a href="{{ $article->author->profile->website }}" target="_blank">
                                    {{ $article->author->profile->website }}
                                </a>
                            </p>
                        @endif

                        @if($article->author->profile->address)
                            <p class="card-text">
                                <strong>Alamat:</strong><br>
                                {{ $article->author->profile->address }}
                            </p>
                        @endif
                    @else
                        <p class="text-muted">Profil penulis belum tersedia.</p>
                    @endif
                </div>
            </div>
        </section>

        <!-- Back Link -->
        <div class="mt-5">
            <a href="{{ url('/') }}" class="btn btn-outline-primary">← Kembali ke Beranda</a>
        </div>
    </article>
</div>

<style>
    .article-body {
        font-size: 1.1rem;
        color: #333;
        line-height: 1.8;
    }

    .article-body p {
        margin-bottom: 1.5rem;
    }

    .author-profile .card {
        border: 1px solid #dee2e6;
    }

    .author-profile .card-body {
        background-color: #f8f9fa;
    }

    @media (max-width: 768px) {
        .container {
            padding: 1rem !important;
        }

        h1 {
            font-size: 1.75rem;
        }
    }
</style>
@endsection
