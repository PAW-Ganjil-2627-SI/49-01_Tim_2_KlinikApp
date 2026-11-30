<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Poliklinik - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <nav class="app-topbar">
        <div class="topbar-left">
            <a href="{{ url('/') }}" class="brand-link">Laravel</a>
            <a href="{{ url('/') }}" class="nav-item-link active">Dashboard</a>
        </div>
        <div class="topbar-right">Poliklinik</div>
    </nav>

    <div class="page-container">
        <div class="page-header-row">
            <div>
                <h1>Form Poliklinik</h1>
            </div>
            <a href="{{ url('/read') }}" class="btn-primary-soft">Lihat Data</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-md-6">
                <div class="clean-card">
                    <div class="clean-card-body">
                        <h2 class="h5 mb-3 fw-semibold">
                            {{ isset($ruanganEdit) ? 'Edit Data Ruangan' : 'Tambah Data Ruangan' }}
                        </h2>

                        <form action="{{ isset($ruanganEdit) ? url('/update-ruangan/' . $ruanganEdit->Nomor) : url('/simpan-ruangan') }}" method="POST">
                            @csrf
                            @isset($ruanganEdit)
                                @method('PUT')
                            @endisset

                            <div class="form-field mb-3">
                                <label>Nomor Ruangan</label>
                                <input type="number" name="Nomor" min="1"
                                       value="{{ $ruanganEdit->Nomor ?? '' }}" required>
                            </div>

                            <div class="form-field mb-3">
                                <label>Nama Ruangan</label>
                                <input type="text" name="Nama_Ruangan"
                                       value="{{ $ruanganEdit->Nama_Ruangan ?? '' }}" required>
                            </div>

                            <div class="form-field mb-3">
                                <label>Jenis Poli</label>
                                @php $poliTerpilih = $ruanganEdit->Jenis_Poli ?? ''; @endphp
                                <select name="Jenis_Poli" required>
                                    <option value="" disabled {{ $poliTerpilih == '' ? 'selected' : '' }}>-- Pilih Jenis Poli --</option>
                                    <option value="Poli Umum" {{ $poliTerpilih == 'Poli Umum' ? 'selected' : '' }}>Poli Umum</option>
                                    <option value="Poli Gigi" {{ $poliTerpilih == 'Poli Gigi' ? 'selected' : '' }}>Poli Gigi</option>
                                </select>
                            </div>

                            <div class="form-field mb-3">
                                <label>Lokasi Gedung</label>
                                <input type="text" name="Lokasi_Gedung"
                                       value="{{ $ruanganEdit->Lokasi_Gedung ?? '' }}" required>
                            </div>

                            <button type="submit" class="btn-primary-soft">
                                {{ isset($ruanganEdit) ? 'Update Ruangan' : 'Simpan Ruangan' }}
                            </button>
                            @isset($ruanganEdit)
                                <a href="{{ url('/') }}" class="btn-cancel-link">Batal</a>
                            @endisset
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="clean-card">
                    <div class="clean-card-body">
                        <h2 class="h5 mb-3 fw-semibold">
                            {{ isset($alatEdit) ? 'Edit Data Alat Medis' : 'Tambah Data Alat Medis' }}
                        </h2>

                        <form action="{{ isset($alatEdit) ? url('/update-alat/' . $alatEdit->nomor) : url('/simpan-alat') }}" method="POST">
                            @csrf
                            @isset($alatEdit)
                                @method('PUT')
                            @endisset

                            <div class="form-field mb-3">
                                <label>Nomor Alat</label>
                                <input type="number" name="nomor" min="1"
                                       value="{{ $alatEdit->nomor ?? '' }}" required>
                            </div>

                            <div class="form-field mb-3">
                                <label>Nama Alat Medis</label>
                                <input type="text" name="nama_alat"
                                       value="{{ $alatEdit->nama_alat ?? '' }}" required>
                            </div>

                            <div class="form-field mb-3">
                                <label>Jumlah</label>
                                <input type="number" name="jumlah" min="0"
                                       value="{{ $alatEdit->jumlah ?? '' }}" required>
                            </div>

                            <div class="form-field mb-3">
                                <label>Kondisi</label>
                                @php $kondisiTerpilih = $alatEdit->kondisi ?? ''; @endphp
                                <select name="kondisi" required>
                                    <option value="" disabled {{ $kondisiTerpilih == '' ? 'selected' : '' }}>-- Pilih Kondisi --</option>
                                    <option value="Baik" {{ $kondisiTerpilih == 'Baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="Rusak" {{ $kondisiTerpilih == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-primary-soft">
                                {{ isset($alatEdit) ? 'Update Alat Medis' : 'Simpan Alat Medis' }}
                            </button>
                            @isset($alatEdit)
                                <a href="{{ url('/') }}" class="btn-cancel-link">Batal</a>
                            @endisset
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>