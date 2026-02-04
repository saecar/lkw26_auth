<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 30px;
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
        .btn-cancel {
            padding: 10px 30px;
        }
        .image-preview {
            max-width: 300px;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('artikel.index') }}">
                <i class="fas fa-newspaper"></i> Artikel App
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('artikel.index') }}">Artikel</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-4"><i class="fas fa-edit"></i> Edit Artikel</h1>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                    
                <div class="form-container">
                    <form action="{{ route('artikel.update', $artikels->id ?? '#') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Artikel</label>
                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                                   id="judul" value="{{ old('judul', $artikels->judul ?? '') }}" placeholder="Masukkan judul artikel" required>
                            @error('judul')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="penulis" class="form-label">Penulis</label>
                            <input type="text" name="penulis" class="form-control @error('penulis') is-invalid @enderror" 
                                   id="penulis" value="{{ old('penulis', $artikels->penulis ?? '') }}" placeholder="Nama penulis" required>
                            @error('penulis')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" id="kategori" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Teknologi" {{ old('kategori', $artikels->kategori ?? '') === 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                                        <option value="Bisnis" {{ old('kategori', $artikels->kategori ?? '') === 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                                        <option value="Lifestyle" {{ old('kategori', $artikels->kategori ?? '') === 'Lifestyle' ? 'selected' : '' }}>Lifestyle</option>
                                        <option value="Pendidikan" {{ old('kategori', $artikels->kategori ?? '') === 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                        <option value="Lainnya" {{ old('kategori', $artikels->kategori ?? '') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('kategori')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal" class="form-label">Tanggal Publikasi</label>
                                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" 
                                           id="tanggal" value="{{ old('tanggal', $artikels->tanggal ?? '') }}" required>
                                    @error('tanggal')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten Artikel</label>
                            <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" 
                                      id="konten" rows="8" placeholder="Masukkan konten artikel" required>{{ old('konten', $artikels->konten ?? '') }}</textarea>
                            @error('konten')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar (Optional)</label>
                            @if ($artikels->gambar ?? false)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $artikels->gambar) }}" alt="Gambar Artikel" class="image-preview">
                                </div>
                            @endif
                            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" 
                                   id="gambar" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
                            @error('gambar')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-save"></i> Update Artikel
                            </button>
                            <a href="{{ route('artikel.index') }}" class="btn btn-secondary btn-cancel">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>