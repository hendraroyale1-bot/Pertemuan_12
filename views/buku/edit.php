<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Buku</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 15px; }
        form { background: #f4f4f4; padding: 15px; border-radius: 6px; }
        input { display: block; width: 100%; padding: 8px; margin: 5px 0 12px; box-sizing: border-box; }
        button { padding: 8px 16px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Ubah Data Buku</h2>
    <form action="/buku/update" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $buku['id']) ?>">

        <label>ISBN</label>
        <input type="text" name="isbn" value="<?= htmlspecialchars($buku['isbn']) ?>" required>

        <label>Judul Buku</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required>

        <label>Penulis</label>
        <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required>

        <label>Tahun Terbit</label>
        <input type="number" name="tahun" value="<?= htmlspecialchars((string) $buku['tahun']) ?>" required>

        <button type="submit">Simpan Perubahan</button>
        <a href="/buku" style="margin-left: 10px;">Batal</a>
    </form>
</body>
</html>