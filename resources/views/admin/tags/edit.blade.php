@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <h1 class="h3 text-gray-800 mb-4">Edit Tag</h1>

            <div class="card shadow">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Terjadi kesalahan!</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.tags.update', $tag) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Nama Tag</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $tag->name) }}" 
                                   placeholder="Masukkan nama tag" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" class="form-control" value="{{ $tag->slug }}" disabled>
                            <small class="text-muted">Slug otomatis dihasilkan dari nama tag</small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Perbarui Tag</button>
                            <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
