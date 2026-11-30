<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Poliklinik - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <nav class="app-topbar">
        <div class="topbar-left">
            <a href="{{ url('/') }}" class="brand-link">Laravel</a>
            <a href="{{ url('/') }}" class="nav-item-link">Dashboard</a>
            <a href="{{ url('/read') }}" class="nav-item-link active">Data Poliklinik</a>
        </div>
        <div class="topbar-right">Poliklinik</div>
    </nav>

    <main class="page-container">
        @if(session('success'))
            <div class="alert-success-box">
                {{ session('success') }}
            </div>
        @endif

        <div class="page-header-row">
            <h1 class="page-title">Data Ruangan Poliklinik</h1>
        </div>

        <div class="clean-card">
            <div class="table-responsive">
                <table class="clean-table">
                    <thead>
                        <tr>
                            <th>NO. RUANGAN</th>
                            <th>NAMA RUANGAN</th>
                            <th>JENIS POLI</th>
                            <th>LOKASI GEDUNG</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ruangan ?? [] as $item)
                            <tr>
                                <td><span class="code-pill">{{ $item->Nomor }}</span></td>
                                <td><span class="cell-strong">{{ $item->Nama_Ruangan }}</span></td>
                                <td><span class="cell-muted">{{ $item->Jenis_Poli }}</span></td>
                                <td><span class="cell-muted">{{ $item->Lokasi_Gedung }}</span></td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ url('/edit-ruangan/' . $item->Nomor) }}" class="btn-icon-edit" title="Edit">&#9998;</a>
                                        <form action="{{ url('/hapus-ruangan/' . $item->Nomor) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon-delete" title="Hapus" onclick="return confirm('Hapus data ruangan ini?')">&#128465;</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-row">Belum ada data ruangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="page-header-row">
            <h2 class="page-title">Data Alat Medis Poliklinik</h2>
        </div>

        <div class="clean-card">
            <div class="table-responsive">
                <table class="clean-table">
                    <thead>
                        <tr>
                            <th>NO. ALAT</th>
                            <th>NAMA ALAT MEDIS</th>
                            <th>JUMLAH</th>
                            <th>KONDISI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alat_medis ?? [] as $alat)
                            <tr>
                                <td><span class="code-pill">{{ $alat->nomor }}</span></td>
                                <td><span class="cell-strong">{{ $alat->nama_alat }}</span></td>
                                <td><span class="cell-muted">{{ $alat->jumlah }}</span></td>
                                <td><span class="cell-muted">{{ $alat->kondisi }}</span></td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ url('/edit-alat/' . $alat->nomor) }}" class="btn-icon-edit" title="Edit">&#9998;</a>
                                        <form action="{{ url('/hapus-alat/' . $alat->nomor) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon-delete" title="Hapus" onclick="return confirm('Hapus data alat medis ini?')">&#128465;</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-row">Belum ada data alat medis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <a href="{{ url('/') }}" class="btn-primary-soft">Kembali ke Form</a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>