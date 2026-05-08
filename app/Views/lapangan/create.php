<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lapangan - RF Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #121212;
            font-family: 'Montserrat', sans-serif;
            color: #ffffff;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .font-oswald {
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
        }

        .navbar {
            background-color: #000000 !important;
            border-bottom: 2px solid #e31837;
        }

        .nav-link {
            color: #ffffff !important;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .nav-link:hover {
            color: #e31837 !important;
        }

        .card-sporty {
            background: rgba(30, 30, 30, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: 5px solid #e31837;
            border-radius: 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        /* Form Dark Mode */
        .form-label {
            font-family: 'Oswald', sans-serif;
            color: #adb5bd;
            letter-spacing: 1px;
        }

        .form-control,
        .form-select {
            background-color: #212529;
            color: #fff;
            border: 1px solid #495057;
            border-radius: 0;
            padding: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #2b3035;
            color: #fff;
            border-color: #e31837;
            box-shadow: 0 0 0 0.25rem rgba(227, 24, 55, 0.25);
        }

        option {
            background-color: #212529;
            color: #fff;
        }

        .btn-red {
            background-color: #e31837;
            color: white;
            border: none;
            border-radius: 0;
            font-family: 'Oswald', sans-serif;
            letter-spacing: 1px;
            transition: 0.3s;
            padding: 12px 24px;
        }

        .btn-red:hover {
            background-color: #b0132b;
            color: white;
        }

        .btn-ghost {
            border: 1px solid #ffffff;
            color: #ffffff;
            background: transparent;
            border-radius: 0;
            font-family: 'Oswald', sans-serif;
            letter-spacing: 1px;
            transition: 0.3s;
            padding: 12px 24px;
            text-decoration: none;
        }

        .btn-ghost:hover {
            background: #ffffff;
            color: #e31837;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand font-oswald text-white fs-4" href="/dashboard">RF SPORT</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link font-oswald" href="/dashboard">DASHBOARD</a></li>
                    <li class="nav-item"><a class="nav-link font-oswald" href="/lapangan">MASTER LAPANGAN</a></li>
                </ul>
                <div class="d-flex text-white align-items-center">
                    <span class="me-4 font-oswald letter-spacing-1">HALO, <?= esc($username ?? 'ADMIN'); ?></span>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-sporty text-white">
                    <div class="card-body p-5">
                        <h3 class="font-oswald border-bottom border-secondary pb-3 mb-4 text-white">TAMBAH LAPANGAN BARU</h3>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger bg-dark border-danger text-danger rounded-0"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>

                        <form action="/lapangan/store" method="post" enctype="multipart/form-data">

                            <div class="mb-4">
                                <label class="form-label">NAMA LAPANGAN</label>
                                <input type="text" name="nama_lapangan" class="form-control" required placeholder="Contoh: LAPANGAN BASKET UTAMA">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">TIPE LAPANGAN</label>
                                <select name="tipe_lapangan" class="form-select" required>
                                    <option value="" class="text-muted">-- PILIH TIPE LAPANGAN --</option>
                                    <option value="Indoor">INDOOR</option>
                                    <option value="Outdoor">OUTDOOR</option>
                                    <option value="Vinyl">VINYL</option>
                                    <option value="Sintetis">SINTETIS</option>
                                </select>
                            </div>

                            <div class="mb-5">
                                <label class="form-label">UPLOAD FOTO LAPANGAN</label>
                                <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg" required>
                                <div class="form-text text-secondary mt-2"><small>Hanya menerima format JPG, JPEG, atau PNG (Max 2MB).</small></div>
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top border-secondary">
                                <a href="/lapangan" class="btn btn-ghost">BATAL & KEMBALI</a>
                                <button type="submit" class="btn btn-red">SIMPAN DATA</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>