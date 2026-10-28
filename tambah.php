<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Anggota Baru — Perpustakaan Nusantara</title>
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
      <a href="tambah.php" class="topbar__link" aria-current="page">Tambah anggota</a>
    </nav>
  </header>

  <main>
    <section class="panel" aria-labelledby="judul-form">
      <h1 id="judul-form" class="panel__judul">Formulir Pendaftaran Anggota Baru</h1>
      <p class="panel__catatan">Silakan isi data diri anggota di bawah ini dengan benar.</p>

      <form class="filter" action="proses-tambah.php" method="POST">
        
        <div class="filter__grup">
          <label for="nomor_kartu">Nomor Kartu</label>
          <input type="text" id="nomor_kartu" name="nomor_kartu" placeholder="Contoh: PN-2024-00400" required>
        </div>

        <div class="filter__grup">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="filter__grup">
          <label for="tipe">Tipe Keanggotaan</label>
          <select id="tipe" name="tipe" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Dosen">Dosen</option>
            <option value="Umum">Umum</option>
          </select>
        </div>

        <div class="filter__grup">
          <label for="status_kartu">Status Kartu</label>
          <select id="status_kartu" name="status_kartu" required>
            <option value="Aktif">Aktif</option>
            <option value="Segera berakhir">Segera berakhir</option>
            <option value="Menunggu cetak">Menunggu cetak</option>
          </select>
        </div>

        <div style="margin-top: 1.5rem; grid-column: 1 / -1;">
          <button type="submit" name="simpan" class="tombol tombol--utama">Simpan Data</button>
          <a href="index.php" class="tombol tombol--garis" style="margin-left: 0.5rem;">Batal</a>
        </div>

      </form>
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