<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lapangan - Sewa Lapangan</title>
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
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Tambah Data Lapangan</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>

                        <form action="/lapangan/store" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Nama Lapangan</label>
                                <input type="text" name="nama_lapangan" class="form-control" required placeholder="Contoh: Lapangan Indoor A">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tipe Lapangan</label>
                                <select name="tipe_lapangan" class="form-select" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="Indoor">Indoor</option>
                                    <option value="Outdoor">Outdoor</option>
                                    <option value="Vinyl">Vinyl</option>
                                    <option value="Sintetis">Sintetis</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Upload Foto Lapangan (Max 2MB)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg" required>
                                <div class="form-text">Hanya menerima format JPG, JPEG, atau PNG.</div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="/lapangan" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-success px-4">Simpan Lapangan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>