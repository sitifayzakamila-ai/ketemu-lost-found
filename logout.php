<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helpers.php';

// Hapus semua data sesi
session_unset();
session_destroy();

// Pindah ke halaman utama
header("Location: index.php");
exit;