<?php include 'header.php'; include 'db.php'; ?>
<main class="container py-5">
  <h2 class="section-title">Kontak</h2>
  <p class="section-desc">Hubungi kami atau sampaikan saran Anda melalui formulir berikut.</p>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="p-4 border rounded-3 h-100">
        <h5 class="fw-bold mb-3">Alamat</h5>
        <p class="mb-2">Jl. Pasukan Sindangkasih No. 155, Majalengka</p>
        <p class="mb-2">Telepon: (0233) 282480</p>
        <p class="mb-2">WhatsApp: 0812-3456-7890</p>
        <div class="ratio ratio-16x9 rounded overflow-hidden">
          <iframe src="https://maps.google.com/maps?q=SMK%20Negeri%201%20Maja%20Majalengka%20Jawa%20Barat&t=&z=15&ie=UTF8&iwloc=&output=embed"  allowfullscreen></iframe>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="p-4 border rounded-3 h-100">
        <h5 class="fw-bold mb-3">Kotak Saran</h5>
        <?php if(isset($_GET['s']) && $_GET['s']==='ok'): ?>
          <div class="alert alert-success">Terima kasih, saran Anda telah tersimpan.</div>
        <?php endif; ?>
        
        <form method="post" action="process_saran.php">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Pesan/Saran</label>
            <textarea name="pesan" class="form-control" rows="5" required></textarea>
          </div>
          <button class="btn btn-primary">Kirim</button>
        </form>
      </div>
    </div>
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
</style>