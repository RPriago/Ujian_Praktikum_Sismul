<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lapangan - Sewa Lapangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">RF Sport Center</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/lapangan">Master Lapangan</a></li>
                </ul>
                <div class="d-flex text-white align-items-center">
                    <span class="me-3">Halo, <strong><?= esc($username ?? 'Admin'); ?></strong>!</span>
                    <a href="/logout" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Edit Data Lapangan</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="/lapangan/update/<?= $lapangan['id']; ?>" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Nama Lapangan</label>
                                <input type="text" name="nama_lapangan" class="form-control" value="<?= esc($lapangan['nama_lapangan']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tipe Lapangan</label>
                                <select name="tipe_lapangan" class="form-select" required>
                                    <option value="Indoor" <?= $lapangan['tipe_lapangan'] == 'Indoor' ? 'selected' : ''; ?>>Indoor</option>
                                    <option value="Outdoor" <?= $lapangan['tipe_lapangan'] == 'Outdoor' ? 'selected' : ''; ?>>Outdoor</option>
                                    <option value="Vinyl" <?= $lapangan['tipe_lapangan'] == 'Vinyl' ? 'selected' : ''; ?>>Vinyl</option>
                                    <option value="Sintetis" <?= $lapangan['tipe_lapangan'] == 'Sintetis' ? 'selected' : ''; ?>>Sintetis</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Gambar Saat Ini</label><br>
                                <img src="/uploads/<?= $lapangan['gambar']; ?>" class="img-thumbnail mb-2" style="max-height: 150px;"><br>
                                <label class="form-label text-muted">Ganti Gambar (Kosongkan jika tidak ingin mengubah)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/lapangan" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-warning px-4">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>