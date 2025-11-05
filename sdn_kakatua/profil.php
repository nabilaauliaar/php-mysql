<?php
include 'koneksi.php';

// Ambil data profil sekolah (1 baris)
$queryProfil = "SELECT * FROM profil_sekolah LIMIT 1";
$resultProfil = mysqli_query($conn, $queryProfil);
$profil = mysqli_fetch_assoc($resultProfil);

// Ambil data fasilitas
$queryFasilitas = "SELECT * FROM fasilitas";
$resultFasilitas = mysqli_query($conn, $queryFasilitas);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - <?= $profil['nama_sekolah'] ?? 'SDN Kakatua'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #fff;
      font-family: "Poppins", sans-serif;
      color: #333;
    }

    nav.navbar {
      background-color: #800000;
    }
    .navbar-brand, .nav-link {
      color: #FFD700 !important;
      font-weight: 500;
    }
    .nav-link:hover {
      color: #fff !important;
      text-decoration: underline;
    }

    .hero {
      background: linear-gradient(rgba(128, 0, 0, 0.6), rgba(128, 0, 0, 0.6)),
                  url('pict/sekolah-banner.jpg') center/cover no-repeat;
      color: #FFD700;
      text-align: center;
      padding: 130px 20px;
      background-attachment: fixed;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
    }
    .hero p {
      font-size: 1.2rem;
      margin-top: 10px;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
    }
    .btn-gold {
      background-color: #FFD700;
      color: #800000;
      border: none;
      padding: 10px 25px;
      border-radius: 50px;
      font-weight: 600;
      margin-top: 20px;
      transition: all 0.3s ease;
    }
    .btn-gold:hover {
      background-color: #e5c100;
      color: #fff;
      transform: scale(1.05);
    }

    #profil h2 {
      color: #800000;
      font-weight: 700;
      border-left: 6px solid #FFD700;
      padding-left: 15px;
      margin-bottom: 25px;
    }

    .visi-misi-box {
      background: #fff8e1;
      border-left: 6px solid #800000;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 3px 10px rgba(128, 0, 0, 0.15);
      margin-bottom: 25px;
      transition: all 0.3s ease;
    }
    .visi-misi-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 18px rgba(128, 0, 0, 0.25);
    }
    .visi-misi-box h4 {
      color: #800000;
      font-weight: 700;
      margin-bottom: 15px;
      text-transform: uppercase;
    }
    .visi-misi-box p {
      color: #333;
      line-height: 1.7;
    }
    .visi-misi-box ul {
      list-style: none;
      padding-left: 0;
    }
    .visi-misi-box ul li {
      background: #fff;
      border: 1px solid #FFD700;
      border-radius: 10px;
      padding: 10px 15px;
      margin-bottom: 10px;
      color: #800000;
      font-weight: 500;
      transition: 0.3s;
    }
    .visi-misi-box ul li:hover {
      background: #FFD700;
      color: #800000;
      transform: scale(1.02);
    }

    .facility-section {
      margin-top: 60px;
      text-align: center;
    }
    .facility-section h3 {
      color: #800000;
      font-weight: 700;
      border-bottom: 3px solid #FFD700;
      display: inline-block;
      padding-bottom: 8px;
      margin-bottom: 35px;
    }
    .facility-card {
      background: #fff;
      border: 2px solid #FFD700;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 3px 12px rgba(128, 0, 0, 0.2);
      transition: all 0.3s ease;
      text-align: center;
    }
    .facility-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 18px rgba(128, 0, 0, 0.3);
      border-color: #800000;
    }
    .facility-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .facility-card h5 {
      background-color: #800000;
      color: #FFD700;
      padding: 10px;
      margin: 0;
      font-weight: 600;
      border-top: 2px solid #FFD700;
    }

    footer {
      background-color: #800000;
      color: #FFD700;
      text-align: center;
      padding: 20px 0;
      margin-top: 60px;
    }
    footer a {
      color: #fff;
      text-decoration: none;
    }
    footer a:hover {
      color: #FFD700;
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">SDN Kakatua</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="profil.php">Profil</a></li>
          <li class="nav-item"><a class="nav-link" href="kegiatan.html">Kegiatan</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.html">Kontak</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="formulir.html">Pendaftaran</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="hero">
    <div class="container">
      <h1><?= $profil['nama_sekolah'] ?? 'SDN Kakatua'; ?></h1>
      <p><?= $profil['deskripsi_singkat'] ?? 'Mengembangkan potensi peserta didik melalui pendidikan berkarakter dan peduli lingkungan.'; ?></p>
      <a href="#profil" class="btn-gold">Jelajahi Profil Sekolah</a>
    </div>
  </section>

  <main class="container mt-5 pt-3">
    <section id="profil">
      <div class="text-center mb-5">
        <h2>Profil Sekolah</h2>
        <p class="text-secondary"><?= $profil['deskripsi'] ?? 'Data profil belum tersedia di database.'; ?></p>
      </div>

      <div class="row justify-content-center">
        <div class="col-md-10">
          <div class="visi-misi-box">
            <h4>Visi</h4>
            <p><em><?= $profil['visi'] ?? 'Belum ada visi'; ?></em></p>
          </div>
          <div class="visi-misi-box">
            <h4>Misi</h4>
            <ul>
              <?php
              if (!empty($profil['misi'])) {
                $misiList = explode(';', $profil['misi']);
                foreach ($misiList as $m) {
                  echo "<li>" . trim($m) . "</li>";
                }
              } else {
                echo "<li>Belum ada misi sekolah</li>";
              }
              ?>
            </ul>
          </div>
        </div>
      </div>

      <div class="facility-section">
        <h3>Fasilitas Sekolah</h3>
        <p class="text-secondary mb-4">
          SDN Kakatua menyediakan berbagai fasilitas yang mendukung kegiatan belajar mengajar agar peserta didik dapat belajar dengan nyaman, aman, dan menyenangkan.
        </p>
        <div class="row g-4 justify-content-center">
          <?php while ($fasilitas = mysqli_fetch_assoc($resultFasilitas)) { ?>
            <div class="col-md-3 col-6">
              <div class="facility-card">
                <img src="pict/<?= $fasilitas['gambar']; ?>" alt="<?= $fasilitas['nama_fasilitas']; ?>">
                <h5><?= $fasilitas['nama_fasilitas']; ?></h5>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>

        <!-- Form Upload Foto Pengunjung -->
         <div class="facility-section mt-5">
  <h3>Tambah Foto ke Galeri</h3>
  <form action="upload_galeri.php" method="POST" enctype="multipart/form-data" class="p-3 border rounded bg-light">
    <div class="mb-3">
      <label class="form-label">Nama Pengirim:</label>
      <input type="text" name="nama_pengirim" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan Foto:</label>
      <textarea name="keterangan" class="form-control" rows="2"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Pilih Foto:</label>
      <input type="file" name="foto" class="form-control" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-gold w-100">Upload Foto</button>
  </form>
</div>

      
            <!-- Galeri Foto dari Pengunjung -->
        <div class="facility-section mt-5">
        <h3>Galeri Foto dari Pengunjung</h3>
        <p class="text-secondary mb-4">Foto-foto yang dikirim oleh pengunjung atau warga sekolah.</p>

        <?php
        $resultGaleri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal_upload DESC");
        if (mysqli_num_rows($resultGaleri) > 0) {
          echo '<div class="row mt-4">';
          while ($galeri = mysqli_fetch_assoc($resultGaleri)) {
            echo '
              <div class="col-md-3 col-6 mb-4">
                <div class="facility-card">
                  <img src="pict/' . $galeri['foto'] . '" alt="' . htmlspecialchars($galeri['keterangan']) . '">
                  <h5>' . htmlspecialchars($galeri['keterangan']) . '</h5>
                </div>
              </div>
            ';
          }
          echo '</div>';
        } else {
          echo "<p class='text-secondary mt-3'>Belum ada foto dari pengunjung.</p>";
        }
        ?>
      </div>

    </section>
  </main>

  <footer>
    <p>&copy; 2025 UPT SPF SDN Kakatua | <a href="#">Kembali Ke Atas</a></p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
