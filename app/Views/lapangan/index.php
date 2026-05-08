<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Lapangan - Sewa Lapangan</title>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Lapangan</h2>
            <a href="/lapangan/create" class="btn btn-primary">+ Tambah Lapangan</a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%" class="text-center">Gambar</th>
                            <th>Nama Lapangan</th>
                            <th width="15%" class="text-center">Tipe</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        foreach ($lapangan as $row): ?>
                            <tr>
                                <td class="text-center"><?= $i++; ?></td>
                                <td class="text-center">
                                    <img src="/uploads/<?= esc($row['gambar']); ?>" alt="Gambar Lapangan" class="img-thumbnail" style="max-height: 80px;">
                                </td>
                                <td><?= esc($row['nama_lapangan']); ?></td>
                                <td class="text-center"><span class="badge bg-secondary"><?= esc($row['tipe_lapangan']); ?></span></td>
                                <td class="text-center">
                                    <a href="/lapangan/edit/<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="/lapangan/delete/<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data lapangan beserta gambarnya?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($lapangan)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data lapangan. Silakan tambah data baru.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>