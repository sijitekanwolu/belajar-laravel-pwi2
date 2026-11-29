<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Kami - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Belajar Laravel 12</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link active" href="/about">Tentang Kami</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Tentang Saya</h1>
        <p><strong>Nama:</strong> {{ $nama }}</p>
        <p><strong>Kelas:</strong> {{ $kelas }}</p>
        <p><strong>NIM:</strong> {{ $nim }}</p>
    </div>
</body>

</html>
