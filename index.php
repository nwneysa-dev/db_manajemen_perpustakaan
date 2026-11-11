<?php
include 'koneksi.php';

$keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$tipe    = isset($_GET['tipe']) ? $_GET['tipe'] : 'semua';
$status  = isset($_GET['status']) ? $_GET['status'] : 'semua';

$sql = "SELECT * FROM anggota WHERE 1=1";

if (!empty($keyword)) {
    $sql .= " AND (nama LIKE '%$keyword%' OR nomor_kartu LIKE '%$keyword%')";
}

if ($tipe !== 'semua') {
    $sql .= " AND LOWER(tipe) = LOWER('$tipe')";
}

if ($status !== 'semua') {
    if ($status == 'aktif') {
        $sql .= " AND status_kartu = 'Aktif'";
    } elseif ($status == 'tenggat') {
        $sql .= " AND status_kartu = 'Segera berakhir'";
    } elseif ($status == 'cetak') {
        $sql .= " AND status_kartu = 'Menunggu cetak'";
    }
}

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Anggota — Perpustakaan Nusantara</title>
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
      <a href="index.php" class="topbar__link" aria-current="page">Daftar anggota</a>
      <a href="tambah.php" class="topbar__link">Tambah anggota</a>
      <a href="kartu.php" class="topbar__link">Kartu anggota</a>
    </nav>
  </header>

  <main>
    <section class="ringkasan" aria-labelledby="judul-ringkasan">
      <div class="ringkasan__teks">
        <h1 id="judul-ringkasan">Anggota &amp; kartu</h1>
      </div>

      <dl class="statistik">
        <div class="statistik__item">
          <dt>Anggota terdaftar</dt>
          <dd>1.248</dd>
        </div>
        <div class="statistik__item">
          <dt>Kartu aktif</dt>
          <dd>1.190</dd>
        </div>
        <div class="statistik__item">
          <dt>Menunggu cetak</dt>
          <dd>12</dd>
        </div>
      </dl>
    </section>

    <section class="panel" aria-labelledby="judul-cari">
      <h2 id="judul-cari" class="panel__judul">Cari anggota</h2>

      <form class="filter" action="index.php" method="get">
        <div class="filter__grup">
          <label for="kata-kunci">Nama atau nomor kartu</label>
          <input type="search" id="kata-kunci" name="q" value="<?= htmlspecialchars($keyword); ?>" placeholder="Contoh: Rania atau PN-2024-00317">
        </div>

        <div class="filter__grup">
          <label for="tipe">Tipe keanggotaan</label>
          <select id="tipe" name="tipe">
            <option value="semua" <?= ($tipe == 'semua') ? 'selected' : ''; ?>>Semua tipe</option>
            <option value="mahasiswa" <?= ($tipe == 'mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
            <option value="dosen" <?= ($tipe == 'dosen') ? 'selected' : ''; ?>>Dosen</option>
            <option value="umum" <?= ($tipe == 'umum') ? 'selected' : ''; ?>>Umum</option>
          </select>
        </div>

        <div class="filter__grup">
          <label for="status">Status kartu</label>
          <select id="status" name="status">
            <option value="semua" <?= ($status == 'semua') ? 'selected' : ''; ?>>Semua status</option>
            <option value="aktif" <?= ($status == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
            <option value="tenggat" <?= ($status == 'tenggat') ? 'selected' : ''; ?>>Segera berakhir</option>
            <option value="cetak" <?= ($status == 'cetak') ? 'selected' : ''; ?>>Menunggu cetak</option>
          </select>
        </div>

        <button type="submit" class="tombol tombol--utama">Tampilkan hasil</button>
      </form>
    </section>

    <section class="panel" aria-labelledby="judul-tabel">
      <div class="panel__kepala">
        <h2 id="judul-tabel" class="panel__judul">Data anggota</h2>
        <p class="panel__catatan">Hasil pencarian dari database perpustakaan</p>
      </div>

      <div class="tabel-scroll">
        <table class="tabel">
          <caption class="tabel__caption">Daftar anggota perpustakaan beserta status kartunya</caption>
          <thead>
            <tr>
              <th scope="col">Nomor kartu</th>
              <th scope="col">Nama anggota</th>
              <th scope="col">Tipe</th>
              <th scope="col">Status kartu</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($query) > 0) { ?>
              <?php while($data = mysqli_fetch_assoc($query)){ ?>
              <tr>
                <td class="kolom-nomor"><?= htmlspecialchars($data['nomor_kartu']); ?></td>
                <td><?= htmlspecialchars($data['nama']); ?></td>
                <td><?= htmlspecialchars($data['tipe']); ?></td>
                <td>
                  <?php 
                    $stat = $data['status_kartu'];
                    $kelas_label = 'label--aktif';
                    if ($stat == 'Segera berakhir') $kelas_label = 'label--tenggat';
                    if ($stat == 'Menunggu cetak') $kelas_label = 'label--cetak';
                  ?>
                  <span class="label <?= $kelas_label; ?>"><?= htmlspecialchars($stat); ?></span>
                </td>
                <td><a class="tautan-aksi" href="kartu.php?id=<?= $data['id']; ?>">Lihat kartu</a></td>
              </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="5" style="text-align: center; padding: 20px; color: var(--abu);">Data anggota tidak ditemukan.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </section>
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