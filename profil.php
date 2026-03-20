<?php 
include 'header.php'; 
require 'db.php';

// Ambil data guru
$result = $conn->query("SELECT * FROM guru ORDER BY nama ASC");
$siswa = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
?>
<main class="container py-5">
  <h2 class="section-title">Profil Sekolah</h2>
  <p class="section-desc">Data ringkas mengenai SMK NEGERI 1 MAJA.</p>
  <div class="table-responsive mb-5">
    <table class="table table-bordered align-middle">
      <tbody>
        <tr><th>Nama Sekolah</th><td>SMK NEGERI 1 MAJA</td></tr>
        <tr><th>NPSN</th><td>20233643</td></tr>
        <tr><th>Alamat</th><td>Jl. Pasukan Sindangkasih No. 155, Desa Maja Selatan,</td></tr>
        <tr><th></th><td>Kecamatan Maja, Kabupaten Majalengka, Provinsi Jawa Barat 45461</td></tr>
        <tr><th>Akreditasi</th><td>A (Unggul)</td></tr>
        <tr><th>Kepala Sekolah</th><td>Bapak H. Ijang Mamay Ubaidilah, S.Ag, M.Pd.</td></tr>
        <tr><th>Program Keahlian</th><td>Agribisnis Tanaman Pangan dan Hortikultura (ATPH)</td></tr>
        <tr><th></th><td>Teknik Komputer dan Jaringan (TKJ)</td></tr>
        <tr><th></th><td>Rekayasa Perangkat Lunak (RPL)</td></tr>
        <tr><th></th><td>Teknik Audio Video (TAV)</td></tr>
        <tr><th>Website</th><td>www.smkn1maja.sch.id</td></tr>
        <tr><th>Email</th><td>smkn1maja@yahoo.co.id</td></tr>
        <tr><th>Telepon</th><td>(0233) 282480</td></tr>
      </tbody>
    </table>
  </div>

  <h2 class="visi">Visi & Misi</h2>
  <p class="section-desc">Berikut Visi & Misi SMK NEGERI 1 MAJA.</p>
  <div class="table-responsive mb-5">
    <table class="table table-bordered align-middle">
      <tbody>
        <tr><th>Visi</th><th>Misi</th></tr>
        <tr><td>“Menjadi SMK Pusat Keunggulan yang Menghasilkan Sumber Daya Manusia Bermutu dan Berdaya Saing Tinggi Menuju CENTER OF EXCELLENT”</td>
        <td>1. Menyiapkan lulusan yang siap bekerja, berwirausaha, atau melanjutkan ke perguruan tinggi<p></p>
          <p>2. Mendukung kegiatan pendidikan dengan guru profesional dan kurikulum yang disusun sesuai kebutuhan industri</p>
        </td></tr>

      </tbody>
    </table>
  </div>

  <!-- Tabel Data Guru -->
  <h2 class="section-title">Data Guru</h2>
  <p class="section-desc">Berikut adalah daftar guru SMK NEGERI 1 MAJA.</p>
  <div class="card shadow-sm p-3">
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['NIP'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['jabatan'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>


<!-- Tabel Data Siswa -->
  <h2 class="section-title">Data siswa</h2>
  <p class="section-desc">Berikut adalah daftar siswa SMK NEGERI 1 MAJA.</p>
  <div class="card shadow-sm p-3">
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle text-center">
        <thead class="table-dark text-center">
          <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $siswa->fetch_assoc()): ?>
          <tr>
            <td><?= $row['NIS'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['kelas'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php include 'footer.php'; ?>

<style>
  .container h2 {
    text-align: center;
    margin-top: 30px;
  }

  .section-desc {
    text-align: center;
    margin-bottom: 20px;
  }

  h2 {
    text-align: center;
    
  }

  
</style>
