<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Sesi login tidak sah']);
    exit;
}

include "koneksi.php";

$action = isset($_GET['action']) ? $_GET['action'] : '';
$user_aktif = $_SESSION['username']; 

//  Ambil data desa spesifik (Mode Edit)
if ($action == 'get_data') {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $query = mysqli_query($conn, "SELECT * FROM desa WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);
    echo json_encode($data);
    exit;
}

//  Simpan Data Baru / Ubah Data Lama
if ($action == 'simpan') {
    $form_mode = isset($_POST['form_mode']) ? $_POST['form_mode'] : 'tambah';
    
    $id = mysqli_real_escape_string($conn, $_POST['id']); // ID Baru / ID saat ini
    $id_lama = mysqli_real_escape_string($conn, $_POST['id_lama']); // ID lama sebelum diedit
    $nama_desa = mysqli_real_escape_string($conn, $_POST['nama_desa']);
    $kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $domain = mysqli_real_escape_string($conn, $_POST['domain']);
    $tanggal_aktif = $_POST['tanggal_aktif'];
    $tanggal_kedaluwarsa = $_POST['tanggal_kedaluwarsa'];

    if ($form_mode === 'edit') {
        // Jika ID diubah, validasi dulu apakah ID baru sudah dipakai desa lain
        if ($id !== $id_lama) {
            $cek_id = mysqli_query($conn, "SELECT id FROM desa WHERE id = '$id'");
            if (mysqli_num_rows($cek_id) > 0) {
                echo json_encode(['status' => 'error', 'message' => 'Gagal! ID Baru sudah digunakan oleh desa lain.']);
                exit;
            }
        }

        // Mode Perbarui (Edit) - ID ikut diperbarui di database
        $query = "UPDATE desa SET 
                  id = '$id',
                  nama_desa = '$nama_desa', 
                  kecamatan = '$kecamatan', 
                  domain = '$domain', 
                  tanggal_aktif = '$tanggal_aktif', 
                  tanggal_kedaluwarsa = '$tanggal_kedaluwarsa' 
                  WHERE id = '$id_lama'";
        $msg = "Data desa berhasil diperbarui!";
        $log_query = "INSERT INTO riwayat (username, aksi, detail) VALUES ('$user_aktif', 'EDIT', 'Mengubah data desa ID lama $id_lama menjadi ID baru $id: $nama_desa')";
    } else {
        // Validasi duplikasi ID saat tambah baru
        $cek_id = mysqli_query($conn, "SELECT id FROM desa WHERE id = '$id'");
        if (mysqli_num_rows($cek_id) > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal! ID Desa tersebut sudah digunakan.']);
            exit;
        }

        // Mode Tambah Baru
        $query = "INSERT INTO desa (id, nama_desa, kecamatan, domain, tanggal_aktif, tanggal_kedaluwarsa) 
                  VALUES ('$id', '$nama_desa', '$kecamatan', '$domain', '$tanggal_aktif', '$tanggal_kedaluwarsa')";
        $msg = "Data desa baru berhasil ditambahkan!";
        $log_query = "INSERT INTO riwayat (username, aksi, detail) VALUES ('$user_aktif', 'TAMBAH', 'Menambahkan desa baru ID $id: $nama_desa')";
    }

    if (mysqli_query($conn, $query)) {
        mysqli_query($conn, $log_query); 
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memproses ke database: ' . mysqli_error($conn)]);
    }
    exit;
}

//  Hapus Data Desa
if ($action == 'hapus') {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    $cek_desa = mysqli_query($conn, "SELECT nama_desa FROM desa WHERE id = '$id'");
    $data_desa = mysqli_fetch_assoc($cek_desa);
    $nama_desa_terhapus = $data_desa['nama_desa'];

    if (mysqli_query($conn, "DELETE FROM desa WHERE id = '$id'")) {
        $log_query = "INSERT INTO riwayat (username, aksi, detail) VALUES ('$user_aktif', 'HAPUS', 'Menghapus data desa: $nama_desa_terhapus (ID: $id)')";
        mysqli_query($conn, $log_query);
        echo json_encode(['status' => 'success', 'message' => 'Data desa berhasil dihapus!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data dari database']);
    }
    exit;
}
?>