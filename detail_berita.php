<?php include 'header.php'; ?>

<?php
// Data berita (sementara array, nanti bisa ambil dari database)
$berita = [
  1 => [
    'judul' => 'Pemenang Utama',
    'gambar'=> 'assets/img/berita1.jpg',
    'isi'   => 'Dalam rangka memeriahkan Hari Ulang Tahun SMKN 1 Maja, panitia menyelenggarakan serangkaian acara yang penuh semangat dan kebersamaan. Salah satu momen yang paling ditunggu-tunggu adalah pengundian doorprize, di mana berbagai hadiah menarik dipersiapkan untuk para peserta.
                Acara puncak pengundian hadiah utama berlangsung meriah dengan disaksikan oleh seluruh warga sekolah, guru, staf, dan siswa-siswi yang hadir. Suasana semakin riuh ketika panitia mengumumkan hadiah utama berupa satu unit sepeda.
                Setelah proses pengundian yang berlangsung secara transparan dan penuh antusiasme, akhirnya terpilihlah [Nama Pemenang] sebagai penerima hadiah utama. Kegembiraan pun terpancar dari wajah pemenang yang beruntung ini, disambut tepuk tangan meriah dari para hadirin.
                Kepala SMKN 1 Maja, dalam sambutannya, menyampaikan rasa syukur atas terselenggaranya acara ulang tahun sekolah yang ke-[isi tahun HUT]. Beliau berharap kegiatan seperti ini dapat terus mempererat rasa kebersamaan, menumbuhkan semangat positif, serta menjadi kenangan indah bagi seluruh keluarga besar SMKN 1 Maja.
                Tidak hanya sekadar hadiah, momen ini juga menjadi simbol kebersamaan dan rasa syukur atas perjalanan panjang SMKN 1 Maja dalam mencetak generasi penerus bangsa yang berprestasi.
                Sekali lagi, selamat kepada pemenang hadiah utama, dan terima kasih kepada seluruh pihak yang telah mendukung terselenggaranya acara HUT SMKN 1 Maja tahun ini. Semoga di tahun-tahun mendatang, perayaan ini semakin semarak dan memberikan manfaat yang lebih besar bagi seluruh warga sekolah.'
                  ],
  2 => [
    'judul' => 'Penutupan MPLS',
    'gambar'=> 'assets/img/berita2.jpg',
    'isi'   => 'SMKN 1 Maja resmi menutup rangkaian kegiatan Masa Pengenalan Lingkungan Sekolah (MPLS) tahun ajaran [isi tahun ajaran], yang berlangsung selama beberapa hari penuh dengan kegiatan edukatif, inspiratif, dan penuh semangat kebersamaan.
                Acara penutupan yang dilaksanakan di halaman sekolah dihadiri oleh Kepala Sekolah, para guru, panitia OSIS, serta seluruh peserta didik baru. Suasana tampak meriah sekaligus haru karena MPLS menjadi pengalaman pertama bagi para siswa baru untuk mengenal lingkungan sekolah, budaya belajar, serta berbagai kegiatan ekstrakurikuler yang ada di SMKN 1 Maja.
                Dalam sambutannya, Kepala SMKN 1 Maja menyampaikan ucapan selamat datang kepada seluruh peserta didik baru. Beliau berharap MPLS dapat menjadi bekal penting agar para siswa cepat beradaptasi dengan lingkungan sekolah, menumbuhkan rasa disiplin, serta menumbuhkan semangat belajar dan berkarya.
                Penutupan MPLS juga dimeriahkan dengan berbagai penampilan dari siswa, mulai dari kreativitas seni, yel-yel, hingga penampilan ekstrakurikuler yang memperlihatkan bakat dan potensi para siswa. Selain itu, panitia MPLS juga memberikan apresiasi kepada kelompok terbaik yang menunjukkan kekompakan, kreativitas, dan kedisiplinan selama kegiatan berlangsung.
                Dengan ditutupnya MPLS, para siswa baru secara resmi menjadi bagian dari keluarga besar SMKN 1 Maja. Semoga langkah awal ini menjadi pijakan kuat untuk meraih prestasi dan mengharumkan nama sekolah di masa mendatang.'
                  ],
  3 => [
    'judul' => 'Kegiatan Mukilas',
    'gambar'=> 'assets/img/berita3.jpg',
    'isi'   => 'SMKN 1 Maja melaksanakan kegiatan Musyawarah Perwakilan Kelas (MPK) sebagai salah satu forum tertinggi organisasi siswa di tingkat sekolah. MPK merupakan wadah demokratis yang berfungsi untuk menampung, menyalurkan, dan menyampaikan aspirasi siswa melalui perwakilan setiap kelas.
                Acara MPK diikuti oleh perwakilan kelas dari seluruh tingkatan, pengurus OSIS, serta dibimbing langsung oleh para guru pembina. Suasana musyawarah berlangsung penuh semangat, di mana setiap peserta diberi kesempatan menyampaikan ide, usulan, maupun evaluasi untuk meningkatkan kegiatan kesiswaan di SMKN 1 Maja.
                Dalam sambutannya, Kepala SMKN 1 Maja menyampaikan bahwa MPK adalah cerminan dari proses demokrasi di lingkungan sekolah. Beliau menekankan pentingnya peran siswa untuk belajar berorganisasi, menyampaikan pendapat dengan santun, serta menghargai keputusan bersama.
                Beberapa agenda penting yang dibahas dalam MPK kali ini antara lain:
                Evaluasi program kerja OSIS periode sebelumnya.
                Penyampaian aspirasi dari tiap kelas.
                Penyusunan program kerja dan rekomendasi untuk kegiatan kesiswaan ke depan.
                Penguatan peran siswa dalam menjaga kedisiplinan dan membangun budaya positif di sekolah.
                Melalui kegiatan ini, diharapkan lahir generasi muda yang memiliki jiwa kepemimpinan, mampu bekerja sama, serta siap membawa perubahan positif bagi sekolah. MPK bukan hanya sekadar forum musyawarah, tetapi juga wadah pembelajaran nyata tentang tanggung jawab, demokrasi, dan kepemimpinan.
                Dengan terselenggaranya Musyawarah Perwakilan Kelas, SMKN 1 Maja semakin meneguhkan komitmennya untuk membentuk siswa-siswi yang tidak hanya unggul dalam bidang akademik, tetapi juga berkarakter, demokratis, dan berdaya saing tinggi.'
                  ],
];

// Ambil ID dari URL
$id = $_GET['id'] ?? null;

if ($id && isset($berita[$id])) {
  $data = $berita[$id];
} else {
  $data = ['judul'=>'Berita tidak ditemukan','gambar'=>'assets/img/default.jpg','isi'=>'Maaf, berita tidak tersedia.'];
}
?>

<main class="container py-5">
  <h2 class="mb-3"><?php echo $data['judul']; ?></h2>
  <img src="<?php echo $data['gambar']; ?>" class="img-fluid rounded mb-4" alt="Berita">
  <p><?php echo $data['isi']; ?></p>

  <a href="index.php#berita" class="btn btn-outline-secondary">Kembali</a>
</main>
<style>
  h2 {
    text-align: center;
  }
</style>
<?php include 'footer.php'; ?>
