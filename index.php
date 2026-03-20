<?php include 'header.php'; ?>
<style>
  .content {
    background: linear-gradient(rgba(0, 0, 0, 0.719), rgba(0, 0, 0, 0.705)), url('assets/img/SMK.jpg') center/cover no-repeat;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: #fff;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
    text-align: center;
  }
  .container h2 {
    text-align: center;
  }

  .section-desc {
    text-align: center;
  }

  .card-img-top {
    height: 200px;                /* ngatur tinggi foto */
    object-fit: cover;            /* supaya full tapi terpotong otomatis */
    object-position: center;      /* ambil bagian tengah gambar */
  }

  #carouselGaleri .carousel-item img {
    height: 400px;          
    object-fit: cover;      
    object-position: center; 
  }
</style>

<header class="hero">
  <div class="content">
    <div class="triangle"></div>
    <p class="lead">Selamat Datang di</p>
    <h1 class="display-5 fw-bold">SMK NEGERI 1 MAJA</h1>
    <p class="lead">Sekolah Maju, Berkualitas</p>
    <a href="#berita" class="btn btn-outline-light">Lihat Selengkapnya</a>
  </div>
</header>

<!-- STATISTIK -->
<section id="statistik" class="py-5">
  <div class="container">
    <div class="row g-4 justify-content-center text-center">
      <?php
      require 'db.php';
      $jumlahGuru = $conn->query("SELECT COUNT(*) AS jml FROM guru")->fetch_assoc()['jml'];
      $jumlahSiswa = $conn->query("SELECT COUNT(*) AS jml FROM siswa")->fetch_assoc()['jml'];
      ?>

      <!-- GURU -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body">
            <h3 class="fw-bold text-primary"><?= $jumlahGuru ?></h3>
            <p class="text-secondary mb-1">Jumlah Guru</p>
            <a href="data-guru.php" class="btn btn-sm btn-outline-primary">Selengkapnya</a>
          </div>
        </div>
      </div>

      <!-- SISWA -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body">
            <h3 class="fw-bold text-success"><?= $jumlahSiswa ?></h3>
            <p class="text-secondary mb-1">Jumlah Siswa</p>
            <a href="data-siswa.php" class="btn btn-sm btn-outline-success">Selengkapnya</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<main class="container">
  <!-- BERITA -->
  <section id="berita" class="py-5">
    <h2 class="section-title">Berita Kegiatan</h2>
    <p class="section-desc">Informasi terbaru seputar kegiatan dan prestasi siswa SMK Negeri 1 Maja.</p>
    <div class="row g-4">
      <?php
        // Data berita dengan deskripsi berbeda
        $berita = [
          [
            'id'=>1,
            'judul'=>'Pemenang Utama',
            'gambar'=>'assets/img/berita1.jpg',
            'deskripsi'=>'Siswa SMKN 1 Maja berhasil mendapatkan hadiah utama dalam undian memperingati HUT SMKN 1 Maja.'
          ],
          [
            'id'=>2,
            'judul'=>'Penutupan MPLS',
            'gambar'=>'assets/img/berita2.jpg',
            'deskripsi'=>'Masa Pengenalan Lingkungan Sekolah (MPLS) ditutup dengan upacara dan penampilan seni bersama bapak koramil.'
          ],
          [
            'id'=>3,
            'judul'=>'Kegiatan Mukilas',
            'gambar'=>'assets/img/berita3.jpg',
            'deskripsi'=>'SMKN 1 Maja mengadakan kegiatan mukilas untuk mempererat kekompakan antar oerganisasi yang ada disekolah.'
          ],
        ];
      ?>

      <?php foreach($berita as $b): ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="<?php echo $b['gambar']; ?>" class="card-img-top" alt="Berita">
            <div class="card-body">
              <h5 class="card-title"><?php echo $b['judul']; ?></h5>
              <p class="card-text small text-secondary">
                <?php echo $b['deskripsi']; ?>
              </p>
              <a href="detail_berita.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-primary">Baca</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- JURUSAN DAN INFORMASI KELAS INDUSTRI -->

   <!-- Jurusan SMK -->
        <h3 class="mb-3 text-center">Program Keahlian</h3>
        <p class="section-desc">Berikut Program Keahlian yang tersedia di SMK Negeri 1 Maja</p>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5 text-center">
            <?php 
            $jurusan = [
                ['Rekayasa Perangkat Lunak (RPL)', 'assets/img/rpl.jpeg', 'Berfokus pada pemrograman, desain aplikasi, dan sistem informasi.'],
                ['Teknik Komputer & Jaringan (TKJ)', 'assets/img/tkj.jpeg', 'Mempelajari jaringan komputer, server, dan sistem keamanan data.'],
                ['Agribisnis Tanaman Pangan & Hortikultura (ATPH)', 'assets/img/atph.jpeg', 'Mengembangkan kemampuan dalam bidang pertanian modern.'],
                ['Teknik Audio Video (TAV)', 'assets/img/tav.jpeg', 'Mendalami elektronika, perakitan alat audio video, dan teknologi multimedia.']
            ];
            foreach($jurusan as $j): 
            ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="<?= $j[1]; ?>" class="card-img-top mx-auto mt-3" alt="<?= $j[0]; ?>" style="width:100%; height:150px; object-fit:cover;">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><?= $j[0]; ?></h6>
                        <p class="small mb-0"><?= $j[2]; ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Informasi Kelas Unggulan / Industri -->
<div class="card shadow-sm p-4 mb-5">
    <h3 class="mb-3 text-center">Kelas Unggulan & Industri</h3>
    <div class="row align-items-center">
        <div class="col-md-4 text-center mb-3 mb-md-0">
            <img src="assets/img/industri.jpeg" alt="Kelas Industri" class="img-fluid rounded" style="max-height:200px; object-fit:cover;">
        </div>
        <div class="col-md-8">
            <p>
                SMK Negeri 1 Maja menyediakan <strong>kelas unggulan dan kelas industri</strong> untuk jurusan RPL & TKJ. 
                Kelas ini dirancang agar siswa dapat mengembangkan kompetensi profesional secara langsung melalui praktik 
                kerja di dunia industri dan pembelajaran berbasis proyek. 
                Dengan adanya kelas industri, siswa mendapatkan pengalaman nyata yang meningkatkan keterampilan teknis, 
                pemahaman proses industri, serta kesiapan kerja setelah lulus.
            </p>
            <p>
                Fasilitas kelas industri dilengkapi dengan alat modern, laboratorium praktik, serta didampingi oleh tenaga 
                pendidik dan pembimbing yang berpengalaman. Kegiatan ini mendukung visi sekolah untuk menghasilkan lulusan 
                yang kompeten, profesional, dan siap bersaing di dunia kerja maupun dunia usaha.
            </p>
        </div>
    </div>
</div>
  <!-- GALERI -->
  <section id="galeri" class="py-5">
    <h2 class="section-title">Galeri Foto</h2>
    <p class="section-desc">Potret kegiatan sekolah kami.</p>
    <div id="carouselGaleri" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php
        $gals = [
          'assets/img/berita1.jpg',
          'assets/img/berita2.jpg',
          'assets/img/berita4.jpg',
          'assets/img/berita3.jpg'
        ];
        foreach($gals as $i=>$g){
          $active = $i===0 ? ' active' : '';
          echo '<div class="carousel-item'.$active.'">';
          echo '<img src="'.$g.'" class="d-block w-100" alt="Galeri">';
          echo '</div>';
        }
        ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselGaleri" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselGaleri" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>
