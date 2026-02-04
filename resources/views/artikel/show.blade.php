<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Artikel</title>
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
        .article-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 40px;
        }
        .article-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .article-meta {
            display: flex;
            gap: 20px;
            margin: 15px 0;
            flex-wrap: wrap;
        }
        .article-meta span {
            color: #666;
            font-size: 14px;
        }
        .article-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 20px 0;
        }
        .btn-edit {
            background: #0d6efd;
            color: white;
        }
        .btn-back {
            color: #667eea;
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
                <div class="article-container">
                    <div class="article-header">
                        <a href="{{ route('artikel.index') }}" class="btn-back text-decoration-none">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <h1 class="mt-3 mb-3">{{ $artikel->judul ?? 'Judul Tidak Tersedia' }}</h1>
                        
                        <div class="article-meta">
                            <span>
                                <i class="fas fa-user"></i> {{ $artikel->penulis ?? '-' }}
                            </span>
                            <span>
                                <i class="fas fa-calendar"></i> {{ $artikel->created_at?->format('d M Y') ?? '-' }}
                            </span>
                            <span>
                                <i class="fas fa-tag"></i>
                                <span class="badge bg-info">{{ $artikel->kategori ?? '-' }}</span>
                            </span>
                        </div>
                    </div>

                    @if ($artikel->gambar ?? false)
                        <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="article-image">
                    @endif

                    <div class="article-content mb-4">
                        {!! nl2br(e($artikel->konten ?? '')) !!}
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('artikel.edit', $artikel->id ?? '#') }}" class="btn btn-edit text-white">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('artikel.destroy', $artikel->id ?? '#') }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>