<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Galeri - SDN Kakatua</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fffaf5; font-family: 'Poppins', sans-serif; }
    h2 { color: #800000; font-weight: 700; margin: 20px 0; }
    .table thead { background-color: #800000; color: #FFD700; }
    .btn-hapus { background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 6px; }
    .btn-hapus:hover { background-color: #b52d3a; }
  </style>
</head>
<body>
  <div class="container mt-5">
    <h2>📸 Daftar Foto Pengunjung</h2>
    <a href="profil.php" class="btn btn-warning mb-3">← Kembali ke Profil</a>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal_upload DESC");

    if (mysqli_num_rows($result) > 0) {
        echo '<table class="table table-bordered align-middle text-center">';
        echo '<thead><tr>
                <th>No</th>
                <th>Nama Pengirim</th>
                <th>Keterangan</th>
                <th>Foto</th>
                <th>Tanggal Upload</th>
                <th>Aksi</th>
              </tr></thead><tbody>';

        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>" . htmlspecialchars($row['nama_pengirim']) . "</td>
                    <td>" . htmlspecialchars($row['keterangan']) . "</td>
                    <td><img src='pict/{$row['foto']}' width='100'></td>
                    <td>{$row['tanggal_upload']}</td>
                    <td>
                      <a href='hapus_galeri.php?id={$row['id']}' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus foto ini?\")'>Hapus</a>
                    </td>
                  </tr>";
            $no++;
        }

        echo '</tbody></table>';
    } else {
        echo "<p class='text-muted mt-4'>Belum ada kiriman foto dari pengunjung.</p>";
    }
    ?>
  </div>
</body>
</html>
