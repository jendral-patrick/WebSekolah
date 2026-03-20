<?php include 'header.php'; ?>
<main class="container py-5">
    <h2 class="section-title">Galeri Kegiatan</h2>
    <p class="section-desc">Kumpulan dokumentasi aktivitas siswa dan sekolah.</p>
    <div class="row g-4">
        <?php
        $imgs = ['berita1.jpg','berita2.jpg','berita3.jpg','berita4.jpg','PASKIBRA.jpg','PKS.png','PMR.png','SMK.jpg',
        'berita1.jpg','berita2.jpg','PKS.png','PMR.png','SMK.jpg'];
        foreach($imgs as $g): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <img class="card-img-top" src="assets/img/<?php echo $g; ?>" alt="Galeri">
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'footer.php'; ?>

<style>
  .container h2 {
    text-align: center;
  }
  .section-desc {
    text-align: center;
  }
  .card-img-top {
    width: 100%;
    height: 200px;      /* samakan tinggi semua gambar */
    object-fit: cover;  /* crop otomatis biar proporsional */
  }
</style>
