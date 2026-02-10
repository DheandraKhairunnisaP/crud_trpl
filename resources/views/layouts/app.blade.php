<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Laravel | TRPL 3A</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; }
        .card { box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); }
        .hero-section {
            background-color: #ffffff;
            padding: 3rem 2rem;
            border-radius: 0.75rem;
            margin-bottom: 2rem;
            border-left: 5px solid #0d6efd; 
            box-shadow: 0 4px 8px rgba(0,0,0,.05);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('mahasiswa.index') }}">
                <i class="fas fa-graduation-cap me-2"></i> TRPL PNM 3A
            </a>
        </div>
    </nav>
    
    <div class="container mt-5">
        {{-- Hero Section Kustom (Hanya tampil di index) --}}
        @if (Route::currentRouteName() === 'mahasiswa.index')
        <div class="hero-section text-center">
            <h1 class="display-6 fw-bold text-primary">Selamat Datang di Data Information TRPL 3A</h1>
            <p class="lead text-secondary">Website berisi data nama Mahasiswa TRPL kelas 3A</p>
        </div>
        @endif
        
        {{-- Konten dari View spesifik akan masuk di sini --}}
        @yield('content')
    </div>

    <footer class="text-center mt-5 py-3 bg-light border-top">
        <p class="mb-0 text-muted">UAS WEB 2 / KELOMPOK 3</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>