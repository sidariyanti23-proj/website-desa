<?php
include "koneksi.php";

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'acc') {
        // Ambil data dari tabel pengajuan
        $q = mysqli_query($conn, "SELECT * FROM pengajuan_desa WHERE id = '$id'");
        $data = mysqli_fetch_assoc($q);

        if ($data) {
            $tanggal_aktif = date("Y-m-d");
            $tanggal_kedaluwarsa = date("Y-m-d", strtotime("+1 year"));

            // Masukkan data ke tabel utama `desa` agar tampil di dashboard publik
            $insert = "INSERT INTO desa (id, nama_desa, kecamatan, domain, tanggal_aktif, tanggal_kedaluwarsa) 
                       VALUES ('{$data['id']}', '{$data['nama_desa']}', '{$data['kecamatan']}', '{$data['domain']}', '$tanggal_aktif', '$tanggal_kedaluwarsa')";
            
            if (mysqli_query($conn, $insert)) {
                // Ubah status pengajuan menjadi disetujui
                mysqli_query($conn, "UPDATE pengajuan_desa SET status = 'disetujui' WHERE id = '$id'");
                echo "<script>alert('Pengajuan berhasil disetujui dan masuk ke Data Desa!'); window.location.href='admin.php';</script>";
            } else {
                echo "<script>alert('Gagal menyetujui: " . mysqli_error($conn) . "'); window.location.href='admin.php';</script>";
            }
        }
    } elseif ($action == 'tolak') {
        mysqli_query($conn, "UPDATE pengajuan_desa SET status = 'ditolak' WHERE id = '$id'");
        echo "<script>alert('Pengajuan berhasil ditolak.'); window.location.href='admin.php';</script>";
    }
}
?>