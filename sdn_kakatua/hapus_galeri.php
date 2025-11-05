<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Ambil nama file foto dari database
    $result = mysqli_query($conn, "SELECT foto FROM galeri WHERE id = $id");
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $filePath = 'pict/' . $data['foto'];

        // Hapus file jika ada
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus data dari database
        mysqli_query($conn, "DELETE FROM galeri WHERE id = $id");
    }
}

header("Location: admin_galeri.php");
exit;
?>
