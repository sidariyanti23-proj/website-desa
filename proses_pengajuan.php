<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id         = mysqli_real_escape_string($conn, $_POST['id']);
    $nama_desa  = mysqli_real_escape_string($conn, $_POST['nama_desa']);
    $kecamatan  = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $domain     = mysqli_real_escape_string($conn, $_POST['domain']);

    // 1. Cek apakah ID Desa sudah terdaftar di tabel utama (desa)
    $cek_desa = mysqli_query($conn, "SELECT id FROM desa WHERE id = '$id'");
    if (mysqli_num_rows($cek_desa) > 0) {
        echo "<script>alert('Gagal! ID Desa tersebut sudah terdaftar secara resmi di sistem.'); window.history.back();</script>";
        exit;
    }

    // 2. Cek apakah ID Desa sedang berstatus PENDING di tabel pengajuan
    $cek_pending = mysqli_query($conn, "SELECT id FROM pengajuan_desa WHERE id = '$id' AND status = 'pending'");
    if (mysqli_num_rows($cek_pending) > 0) {
        echo "<script>alert('Gagal! ID Desa tersebut sedang menunggu proses persetujuan (pending) oleh admin.'); window.history.back();</script>";
        exit;
    }

    // 3. Mapping direktori folder khusus untuk masing-masing dokumen sesuai struktur folder Anda
    $folders = [
        "surat_permohonan"  => "files/surat_permohonan/",
        "surat_keputusan"   => "files/surat_keputusan/",
        "surat_kuasa"       => "files/surat_kuasa/",
        "surat_penunjukan"  => "files/surat_penunjukan/"
    ];

    // Fungsi helper upload file spesifik ke masing-masing folder
    function uploadFileSpesifik($inputName, $tujuanFolder) {
        if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] == 0) {
            if (!is_dir($tujuanFolder)) {
                mkdir($tujuanFolder, 0777, true);
            }

            $filename = time() . "_" . basename($_FILES[$inputName]['name']);
            $targetPath = $tujuanFolder . $filename;

            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetPath)) {
                return $filename;
            }
        }
        return null;
    }

    // Validasi wajib upload file
    if (!isset($_FILES['surat_permohonan']) || $_FILES['surat_permohonan']['error'] != 0 ||
        !isset($_FILES['surat_keputusan']) || $_FILES['surat_keputusan']['error'] != 0 ||
        !isset($_FILES['surat_kuasa']) || $_FILES['surat_kuasa']['error'] != 0 ||
        !isset($_FILES['surat_penunjukan']) || $_FILES['surat_penunjukan']['error'] != 0) {
        
        echo "<script>alert('Gagal! Semua berkas persyaratan wajib diunggah.'); window.history.back();</script>";
        exit;
    }

    // Eksekusi upload ke folder khusus masing-masing
    $f1 = uploadFileSpesifik('surat_permohonan', $folders['surat_permohonan']);
    $f2 = uploadFileSpesifik('surat_keputusan', $folders['surat_keputusan']);
    $f3 = uploadFileSpesifik('surat_kuasa', $folders['surat_kuasa']);
    $f4 = uploadFileSpesifik('surat_penunjukan', $folders['surat_penunjukan']);

    // Gunakan REPLACE INTO agar jika ID pernah ada di riwayat pengajuan, data diperbarui dengan aman
    $query = "REPLACE INTO pengajuan_desa (id, nama_desa, kecamatan, domain, surat_permohonan, surat_keputusan, surat_kuasa, surat_penunjukan, status) 
              VALUES ('$id', '$nama_desa', '$kecamatan', '$domain', '$f1', '$f2', '$f3', '$f4', 'pending')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pengajuan berhasil dikirim dan menunggu persetujuan Admin!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengajukan: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}
?>