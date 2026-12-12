<?php

class BukuModel
{
    public function __construct(private PDO $db)
    {
    }

    public function semua(): array
    {
        return $this->db->query("SELECT * FROM buku ORDER BY id DESC")->fetchAll();
    }

    public function cariById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        return $data ?: null;
    }

    public function tambah(string $isbn, string $judul, string $penulis, int $tahun): bool
    {
        $sql = "INSERT INTO buku (isbn, judul, penulis, tahun) VALUES (:isbn, :judul, :penulis, :tahun)";
        return $this->db->prepare($sql)->execute([
            'isbn' => $isbn,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ]);
    }

    public function ubah(int $id, string $isbn, string $judul, string $penulis, int $tahun): bool
    {
        $sql = "UPDATE buku SET isbn = :isbn, judul = :judul, penulis = :penulis, tahun = :tahun WHERE id = :id";
        return $this->db->prepare($sql)->execute([
            'id' => $id,
            'isbn' => $isbn,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}