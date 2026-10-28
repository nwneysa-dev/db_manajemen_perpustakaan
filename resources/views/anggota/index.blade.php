<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Manajemen Perpustakaan</title>
    <!-- Memuat Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Bagian Hero / Utama -->
    <section class="hero-section py-5 my-4">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-7 text-start">
                    <h1 class="fw-bold mb-3">Sistem Manajemen Anggota Perpustakaan</h1>
                    <p class="text-muted mb-4">Platform digital untuk mengelola data anggota, pengecekan status kartu, serta pendaftaran anggota perpustakaan secara cepat, transparan, dan terintegrasi.</p>
                    
                    <div class="d-flex gap-3">
                        <a href="{{ route('anggota.daftar') }}" class="btn btn-primary px-4 py-2">Lihat Daftar Anggota</a>
                        <a href="{{ route('anggota.tambah') }}" class="btn btn-outline-success px-4 py-2">Tambah Anggota Baru</a>
                    </div>
                </div>
                <div class="col-md-5 text-center">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <h4 class="fw-bold text-success mb-2">Perpustakaan Digital</h4>
                        <p class="text-muted small mb-0">Kelola administrasi perpustakaan dengan mudah dan efisien dalam satu sistem terpusat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian Form Pendaftaran Cepat (Sesuai slide video) -->
    <section id="form-anggota" class="py-5 bg-white border-top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="p-4 border rounded-3 shadow-sm">
                        <h2 class="h4 fw-bold mb-3 border-bottom pb-2">Form Pendaftaran Anggota Perpustakaan</h2>
                        
                        <form action="{{ route('anggota.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="nomor_kartu" class="form-label fw-semibold">Nomor Kartu</label>
                                <input type="text" class="form-control" id="nomor_kartu" name="nomor_kartu" placeholder="Contoh: PN-2026-0001" required>
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="tipe" class="form-label fw-semibold">Tipe Anggota</label>
                                <select class="form-control" id="tipe" name="tipe" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="Mahasiswa">Mahasiswa</option>
                                    <option value="Dosen">Dosen</option>
                                    <option value="Umum">Umum</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="status_kartu" class="form-label fw-semibold">Status Kartu</label>
                                <select class="form-control" id="status_kartu" name="status_kartu" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Segera berakhir">Segera berakhir</option>
                                    <option value="Menunggu cetak">Menunggu cetak</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success px-4">Simpan Anggota</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>