<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = mysqli_real_escape_string($conn, $_POST['nama_pengirim']);
  $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

  $targetDir = "pict/";
  $fileName = basename($_FILES["foto"]["name"]);
  $targetFile = $targetDir . $fileName;

  // Validasi jenis file
  $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
  $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

  if (in_array($fileType, $allowedTypes)) {
    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
      $query = "INSERT INTO galeri (nama_pengirim, foto, keterangan) 
                VALUES ('$nama', '$fileName', '$keterangan')";
      if (mysqli_query($conn, $query)) {
        echo "<script>alert('Foto berhasil diupload!'); window.location='profil.php';</script>";
      } else {
        echo "<script>alert('Gagal menyimpan ke database!'); window.history.back();</script>";
      }
    } else {
      echo "<script>alert('Gagal mengupload file.'); window.history.back();</script>";
    }
  } else {
    echo "<script>alert('Hanya file JPG, JPEG, PNG, dan GIF yang diperbolehkan.'); window.history.back();</script>";
  }
}
?>
