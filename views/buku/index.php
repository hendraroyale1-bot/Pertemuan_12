<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku - MVC</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; }
        form.card { background: #f4f4f4; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        input { display: block; width: 100%; padding: 8px; margin: 5px 0 12px; box-sizing: border-box; }
        button { padding: 8px 14px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        .aksi { display: flex; gap: 6px; }
    </style>
</head>
<body>
    <p><a href="/">&larr; Kembali ke Beranda</a></p>

    <h2>Tambah Buku Baru</h2>
    <form class="card" action="/buku/tambah" method="POST">
        <label>ISBN</label>
        <input type="text" name="isbn" required>

        <label>Judul Buku</label>
        <input type="text" name="judul" required>

        <label>Penulis</label>
        <input type="text" name="penulis" required>

        <label>Tahun Terbit</label>
        <input type="number" name="tahun" required>

        <button type="submit">Simpan Buku</button>
    </form>

    <h2>Daftar Buku Perpustakaan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ISBN</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarBuku as $i => $b): ?>
            <tr>
                <td><?= htmlspecialchars((string) ($i + 1)) ?></td>
                <td><?= htmlspecialchars($b['isbn']) ?></td>
                <td><?= htmlspecialchars($b['judul']) ?></td>
                <td><?= htmlspecialchars($b['penulis']) ?></td>
                <td><?= htmlspecialchars((string) $b['tahun']) ?></td>
                <td class="aksi">
                    <a href="/buku/edit?id=<?= htmlspecialchars((string) $b['id']) ?>">Ubah</a>
                    <form action="/buku/hapus" method="POST" style="display:inline;" onsubmit="return confirm('Hapus buku ini?')">
                        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $b['id']) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>