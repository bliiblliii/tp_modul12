<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan Baru - PT. Rangga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">PT. Rangga</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Tambah Karyawan Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="/simpan" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Ex: Budi Santoso" required>
                            </div>

                            <div class="mb-3">
                                <label for="posisi" class="form-label">Posisi / Jabatan</label>
                                <select class="form-select" id="posisi" name="posisi" required>
                                    <option value="" selected disabled>Pilih Posisi</option>
                                    <option value="Project Manager">Project Manager</option>
                                    <option value="Software Engineer">Software Engineer</option>
                                    <option value="UI/UX Designer">UI/UX Designer</option>
                                    <option value="Data Analyst">Data Analyst</option>
                                    <option value="Staff Admin">Staff Admin</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="gaji" class="form-label">Gaji (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="gaji" name="gaji" placeholder="Ex: 5000000" required>
                                </div>
                                <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="/" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>