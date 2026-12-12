<?php

class HomeController
{
    public function index(): void
    {
        $judulHalaman = "Sistem Informasi Perpustakaan (MVC)";
        require __DIR__ . '/../views/home.php';
    }
}