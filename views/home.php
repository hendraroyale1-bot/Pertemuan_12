<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($judulHalaman) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 0 15px; }
        .btn { display: inline-block; padding: 10px 16px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($judulHalaman) ?></h1>
    <p>Selamat datang di aplikasi manajemen katalog perpustakaan berbasis pola arsitektur MVC (Model-View-Controller).</p>
    <a href="/buku" class="btn">Kelola Data Buku</a>
</body>
</html>