<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar Dinamis Auth / Guest -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Manajemen Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('anggota.daftar') ? 'active' : '' }}" href="{{ route('anggota.daftar') }}">Daftar Anggota</a>
                    </li>
                    @endauth
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item d-flex align-items-center">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin keluar?');">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Logout ({{ Auth::user()->name }})</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Daftar Anggota Perpustakaan</h1>
                <p class="text-muted mb-0">Rekapitulasi data anggota perpustakaan yang terdaftar di sistem.</p>
            </div>
            @auth
            <a href="{{ route('anggota.tambah') }}" class="btn btn-success">+ Tambah Anggota</a>
            @endauth
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive bg-white p-3 border rounded-1 shadow-sm">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="text-center" style="width: 5%;">No</th>
                        <th scope="col" style="width: 15%;">Nomor Kartu</th>
                        <th scope="col">Nama</th>
                        <th scope="col" style="width: 15%;">Tipe</th>
                        <th scope="col" class="text-center" style="width: 15%;">Status Kartu</th>
                        @auth
                        <th scope="col" class="text-center" style="width: 20%;">Aksi</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @foreach($anggota as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->nomor_kartu }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->tipe }}</td>
                        <td class="text-center">
                            <span class="badge {{ $item->status_kartu == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $item->status_kartu }}
                            </span>
                        </td>
                        @auth
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('anggota.edit', $item) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                
                                <form action="{{ route('anggota.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                        @endauth
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>