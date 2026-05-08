<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Lapangan - RF Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #121212; font-family: 'Montserrat', sans-serif; color: #ffffff; }
        h1, h2, h3, h4, h5, .font-oswald { font-family: 'Oswald', sans-serif; text-transform: uppercase; }
        
        /* Navbar */
        .navbar { background-color: #000000 !important; border-bottom: 2px solid #e31837; }
        .nav-link { color: #ffffff !important; font-size: 0.9rem; letter-spacing: 1px; }
        .nav-link:hover, .nav-link.active { color: #e31837 !important; }

        /* Card Sporty */
        .card-sporty { background: rgba(30, 30, 30, 0.9); border: 1px solid rgba(255, 255, 255, 0.1); border-left: 5px solid #e31837; border-radius: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        
        /* Buttons */
        .btn-red { background-color: #e31837; color: white; border: none; border-radius: 0; font-family: 'Oswald', sans-serif; letter-spacing: 1px; transition: 0.3s; }
        .btn-red:hover { background-color: #b0132b; color: white; }
        .btn-action { border-radius: 0; font-family: 'Oswald', sans-serif; font-size: 0.85rem; letter-spacing: 1px; }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand font-oswald text-white fs-4" href="/dashboard">
                <i class="bi bi-basketball text-light me-2"></i>RF SPORT
            </a>
            <button class="navbar-toggler border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-white"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link font-oswald" href="/dashboard">DASHBOARD</a></li>
                    <li class="nav-item"><a class="nav-link active font-oswald" href="/lapangan">MASTER LAPANGAN</a></li>
                </ul>
                <div class="d-flex text-white align-items-center">
                    <span class="me-4 font-oswald letter-spacing-1">HALO, <?= esc($username ?? 'ADMIN'); ?></span>
                    <a href="/logout" class="btn btn-outline-light btn-sm rounded-0 font-oswald" onclick="return confirm('Yakin ingin keluar?')">LOGOUT</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
            <h2 class="font-oswald text-white mb-0"><i class="bi bi-grid-1x2 me-2" style="color: #e31837;"></i>Data Lapangan</h2>
            <a href="/lapangan/create" class="btn btn-red px-4 py-2">+ TAMBAH LAPANGAN</a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success bg-dark border-success text-success rounded-0 font-oswald" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="card card-sporty text-white mt-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0" style="border-radius: 0;">
                        <thead style="border-bottom: 2px solid #e31837;">
                            <tr class="font-oswald">
                                <th width="5%" class="text-center py-3">NO</th>
                                <th width="15%" class="text-center py-3">GAMBAR</th>
                                <th class="py-3">NAMA LAPANGAN</th>
                                <th width="15%" class="text-center py-3">TIPE</th>
                                <th width="20%" class="text-center py-3">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($lapangan as $row): ?>
                                <tr>
                                    <td class="text-center text-secondary"><?= $i++; ?></td>
                                    <td class="text-center py-3">
                                        <img src="/uploads/<?= esc($row['gambar']); ?>" alt="Gambar Lapangan" class="img-thumbnail border-secondary bg-dark" style="max-height: 80px;">
                                    </td>
                                    <td class="fw-bold font-oswald fs-5"><?= esc($row['nama_lapangan']); ?></td>
                                    <td class="text-center">
                                        <span class="badge rounded-0 px-3 py-2 text-white" style="background-color: #333; border: 1px solid #555;">
                                            <?= esc($row['tipe_lapangan']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="/lapangan/edit/<?= $row['id']; ?>" class="btn btn-outline-warning btn-action px-3">EDIT</a>
                                        <a href="/lapangan/delete/<?= $row['id']; ?>" class="btn btn-outline-danger btn-action px-3" onclick="return confirm('Hapus data lapangan ini selamanya?')">HAPUS</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($lapangan)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-5 font-oswald fs-5">
                                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>BELUM ADA DATA LAPANGAN
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>