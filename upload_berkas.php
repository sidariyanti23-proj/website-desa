<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $folder = [
        "surat_permohonan" => "files/surat_permohonan/",
        "surat_kuasa" => "files/surat_kuasa/",
        "surat_keputusan" => "files/surat_keputusan/",
        "surat_penunjukan" => "files/surat_penunjukan/"
    ];

    foreach ($folder as $input => $tujuan) {

        if (isset($_FILES[$input]) && $_FILES[$input]['error'] == 0) {

            $namaFile = time() . "_" . basename($_FILES[$input]['name']);

            move_uploaded_file(
                $_FILES[$input]['tmp_name'],
                $tujuan . $namaFile
            );

        }

    }

    echo "
<script>
    alert('Berkas berhasil diupload!');
    window.location.href='index.php?page=data_desa';
</script>
";
exit;
}