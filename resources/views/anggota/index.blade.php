<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Anggota — Perpustakaan Nusantara</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>
  <header class="topbar">
    <div class="topbar__brand">
      <span class="topbar__mark" aria-hidden="true">PN</span>
      <div>
        <p class="topbar__name">Perpustakaan Nusantara</p>
        <p class="topbar__sub">
          Modul Anggota &amp; Kartu | 
          <strong>Login sebagai: {{ Auth::user()->name ?? 'User' }} ({{ Auth::user()->role ?? 'Guest' }})</strong>
        </p>
      </div>
    </div>

    <nav class="topbar__nav" aria-label="Navigasi utama">
      <a href="{{ route('anggota.index') }}" class="topbar__link" aria-current="page">Daftar anggota</a>
      <a href="{{ route('anggota.create') }}" class="topbar__link">Tambah anggota</a>
      
      <!-- Tombol Logout -->
      <form action="{{ route('logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="topbar__link" style="background: none; border: none; cursor: pointer; color: white;">Logout</button>
      </form>
    </nav>
  </header>

  <main>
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
            @if(isset($query) && count($query) > 0)
              @foreach($query as $data)
              <tr>
                <td class="kolom-nomor">{{ $data->nomor_kartu }}</td>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->tipe }}</td>
                <td>
                  @php 
                    $stat = $data->status_kartu;
                    $kelas_label = 'label--aktif';
                    if ($stat == 'Segera berakhir') $kelas_label = 'label--tenggat';
                    if ($stat == 'Menunggu cetak') $kelas_label = 'label--cetak';
                  @endphp
                  <span class="label {{ $kelas_label }}">{{ $stat }}</span>
                </td>
                <td>
                  <a class="tautan-aksi" href="{{ route('anggota.show', $data->id) }}">Lihat kartu</a>

                  <!-- REVISI ROLE: Tombol Hapus HANYA MUNCUL JIKA ROLE == ADMIN -->
                  @if(Auth::check() && Auth::user()->role == 'admin')
                    <form action="{{ route('anggota.destroy', $data->id) }}" method="POST" style="display:inline; margin-left: 10px;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" style="background:none; border:none; color:red; cursor:pointer; text-decoration:underline;">Hapus</button>
                    </form>
                  @endif
                </td>
              </tr>
              @endforeach
            @else
              <tr>
                <td colspan="5" style="text-align: center; padding: 20px; color: var(--abu);">Data anggota tidak ditemukan.</td>
              </tr>
            @endif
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