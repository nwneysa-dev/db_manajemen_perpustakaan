<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 1;

$query = mysqli_query($conn, "SELECT * FROM anggota WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    $query_fallback = mysqli_query($conn, "SELECT * FROM anggota LIMIT 1");
    $data = mysqli_fetch_assoc($query_fallback);
}

$inisial = "";
if ($data) {
    $kata = explode(" ", $data['nama']);
    foreach ($kata as $k) {
        $inisial .= mb_substr($k, 0, 1);
    }
    $inisial = strtoupper(substr($inisial, 0, 2));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kartu Anggota — <?= htmlspecialchars($data['nama'] ?? 'Anggota'); ?></title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header class="topbar">
    <div class="topbar__brand">
      <span class="topbar__mark" aria-hidden="true">PN</span>
      <div>
        <p class="topbar__name">Perpustakaan Nusantara</p>
        <p class="topbar__sub">Modul Anggota &amp; Kartu</p>
      </div>
    </div>

    <nav class="topbar__nav" aria-label="Navigasi utama">
      <a href="index.php" class="topbar__link">Daftar anggota</a>
      <a href="kartu.php" class="topbar__link" aria-current="page">Kartu anggota</a>
    </nav>
  </header>

  <main>
    <p class="jejak"><a href="index.php">&larr; Kembali ke daftar anggota</a></p>

    <div class="tata-kartu">
      <section class="panel" aria-labelledby="judul-kartu">
        <h1 id="judul-kartu" class="panel__judul">Kartu anggota</h1>
        <p class="panel__catatan">Pratinjau sebelum dicetak. Ukuran cetak mengikuti kartu standar 85,6 &times; 54 mm.</p>

        <article class="kartu">
          <div class="kartu__atas">
            <span class="kartu__lembaga">Perpustakaan Nusantara</span>
            <span class="kartu__tipe"><?= htmlspecialchars($data['tipe'] ?? '-'); ?></span>
          </div>

          <div class="kartu__isi">
            <p class="kartu__foto" aria-hidden="true"><?= htmlspecialchars($inisial); ?></p>
            <div>
              <p class="kartu__nama"><?= htmlspecialchars($data['nama'] ?? '-'); ?></p>
              <p class="kartu__nomor"><?= htmlspecialchars($data['nomor_kartu'] ?? '-'); ?></p>
              <p class="kartu__masa">Berlaku s.d. <?= htmlspecialchars($data['berlaku_sampai'] ?? '31 Agustus 2027'); ?></p>
            </div>
          </div>

          <div class="kartu__bawah">
            <div class="kartu__barcode" role="img" aria-label="Kode batang nomor kartu"></div>
            <span class="kartu__kode"><?= htmlspecialchars(str_replace('-', ' ', $data['nomor_kartu'] ?? '')); ?></span>
          </div>
        </article>

        <div class="aksi-kartu">
          <button type="button" class="tombol tombol--utama" onclick="window.print()">Cetak kartu</button>
          <a class="tombol tombol--garis" href="index.php">Pilih anggota lain</a>
        </div>
      </section>

      <section class="panel" aria-labelledby="judul-profil">
        <h2 id="judul-profil" class="panel__judul">Profil anggota</h2>

        <dl class="profil">
          <div class="profil__baris">
            <dt>Nama lengkap</dt>
            <dd><?= htmlspecialchars($data['nama'] ?? '-'); ?></dd>
          </div>
          <div class="profil__baris">
            <dt>Nomor kartu</dt>
            <dd class="kolom-nomor"><?= htmlspecialchars($data['nomor_kartu'] ?? '-'); ?></dd>
          </div>
          <div class="profil__baris">
            <dt>Tipe keanggotaan</dt>
            <dd><?= htmlspecialchars($data['tipe'] ?? '-'); ?></dd>
          </div>
          <div class="profil__baris">
            <dt>Status kartu</dt>
            <dd>
              <?php 
                $status = $data['status_kartu'] ?? 'Aktif';
                $kelas_label = 'label--aktif';
                if ($status == 'Segera berakhir') $kelas_label = 'label--tenggat';
                if ($status == 'Menunggu cetak') $kelas_label = 'label--cetak';
              ?>
              <span class="label <?= $kelas_label; ?>"><?= htmlspecialchars($status); ?></span>
            </dd>
          </div>
          <div class="profil__baris">
            <dt>Berlaku sampai</dt>
            <dd><?= htmlspecialchars($data['berlaku_sampai'] ?? '31 Agustus 2027'); ?></dd>
          </div>
        </dl>
      </section>
    </div>
  </main>

  <footer class="identitas">
    <h2 class="identitas__judul">Identitas pengembang</h2>
    <dl class="identitas__daftar">
      <div>
        <dt>Nama</dt>
        <dd>Neysa Nurlita Widyani</dd>
      </div>
      <div>
        <dt>NIM</dt>
        <dd>102022500149</dd>
      </div>
      <div>
        <dt>Kelas</dt>
        <dd>Pengembangan Aplikasi Web (BBK2DAB3)</dd>
      </div>
      <div>
        <dt>Kelompok</dt>
        <dd>Kelompok Sistem Perpustakaan</dd>
      </div>
      <div>
        <dt>Modul</dt>
        <dd>Modul Anggota &amp; Kartu</dd>
      </div>
    </dl>
    <p class="identitas__tutup">Tugas Individu Week 1 — Membuat Halaman HTML &amp; CSS</p>
  </footer>
</body>
</html>