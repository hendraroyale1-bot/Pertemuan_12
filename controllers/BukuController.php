<?php

class BukuController
{
    private BukuModel $model;

    public function __construct()
    {
        $db = (new Database())->getConnection();
        $this->model = new BukuModel($db);
    }

    // Menampilkan daftar buku & form tambah
    public function index(): void
    {
        $daftarBuku = $this->model->semua();
        require __DIR__ . '/../views/buku/index.php';
    }

    // Proses POST tambah buku
    public function store(): void
    {
        $isbn = trim($_POST['isbn'] ?? '');
        $judul = trim($_POST['judul'] ?? '');
        $penulis = trim($_POST['penulis'] ?? '');
        $tahun = (int) ($_POST['tahun'] ?? 0);

        if ($isbn !== '' && $judul !== '' && $penulis !== '' && $tahun > 0) {
            $this->model->tambah($isbn, $judul, $penulis, $tahun);
        }

        header('Location: /buku');
        exit;
    }

    // Menampilkan halaman form ubah buku
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $buku = $this->model->cariById($id);

        if (!$buku) {
            header('Location: /buku');
            exit;
        }

        require __DIR__ . '/../views/buku/edit.php';
    }

    // Proses POST ubah buku
    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $isbn = trim($_POST['isbn'] ?? '');
        $judul = trim($_POST['judul'] ?? '');
        $penulis = trim($_POST['penulis'] ?? '');
        $tahun = (int) ($_POST['tahun'] ?? 0);

        if ($id > 0 && $isbn !== '' && $judul !== '' && $penulis !== '' && $tahun > 0) {
            $this->model->ubah($id, $isbn, $judul, $penulis, $tahun);
        }

        header('Location: /buku');
        exit;
    }

    // Proses POST hapus buku
    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->hapus($id);
        }

        header('Location: /buku');
        exit;
    }
}