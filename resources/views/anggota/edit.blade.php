<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota Perpustakaan</title>
    <!-- Memuat Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3 border-bottom pb-2">Edit Data Anggota</h3>

                        <!-- Menampilkan pesan error validasi jika ada -->
                        @if($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('anggota.update', $anggota) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="nomor_kartu" class="form-label fw-semibold">Nomor Kartu</label>
                                <input type="text" class="form-control" id="nomor_kartu" name="nomor_kartu" value="{{ old('nomor_kartu', $anggota->nomor_kartu) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $anggota->nama) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="tipe" class="form-label fw-semibold">Tipe Anggota</label>
                                <select class="form-control" id="tipe" name="tipe" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="Mahasiswa" {{ old('tipe', $anggota->tipe) == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                    <option value="Dosen" {{ old('tipe', $anggota->tipe) == 'Dosen' ? 'selected' : '' }}>Dosen</option>
                                    <option value="Umum" {{ old('tipe', $anggota->tipe) == 'Umum' ? 'selected' : '' }}>Umum</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="status_kartu" class="form-label fw-semibold">Status Kartu</label>
                                <select class="form-control" id="status_kartu" name="status_kartu" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Aktif" {{ old('status_kartu', $anggota->status_kartu) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Segera berakhir" {{ old('status_kartu', $anggota->status_kartu) == 'Segera berakhir' ? 'selected' : '' }}>Segera berakhir</option>
                                    <option value="Menunggu cetak" {{ old('status_kartu', $anggota->status_kartu) == 'Menunggu cetak' ? 'selected' : '' }}>Menunggu cetak</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('anggota.daftar') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>