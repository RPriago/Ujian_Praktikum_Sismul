<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lapangan - RF Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #121212; font-family: 'Montserrat', sans-serif; color: #ffffff; }
        h1, h2, h3, h4, h5, .font-oswald { font-family: 'Oswald', sans-serif; text-transform: uppercase; }
        
        .navbar { background-color: #000000 !important; border-bottom: 2px solid #e31837; }
        .nav-link { color: #ffffff !important; font-size: 0.9rem; letter-spacing: 1px; }
        
        .card-sporty { background: rgba(30, 30, 30, 0.9); border: 1px solid rgba(255, 255, 255, 0.1); border-left: 5px solid #ffc107; border-radius: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        
        /* Form Dark Mode */
        .form-label { font-family: 'Oswald', sans-serif; color: #adb5bd; letter-spacing: 1px; }
        .form-control, .form-select { background-color: #212529; color: #fff; border: 1px solid #495057; border-radius: 0; padding: 12px; }
        .form-control:focus, .form-select:focus { background-color: #2b3035; color: #fff; border-color: #ffc107; box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25); }
        
        .btn-yellow { background-color: #ffc107; color: #000; border: none; border-radius: 0; font-family: 'Oswald', sans-serif; letter-spacing: 1px; transition: 0.3s; padding: 12px 24px; font-weight: bold;}
        .btn-yellow:hover { background-color: #e0a800; color: #000; }
        .btn-ghost { border: 1px solid #ffffff; color: #ffffff; background: transparent; border-radius: 0; font-family: 'Oswald', sans-serif; letter-spacing: 1px; transition: 0.3s; padding: 12px 24px; text-decoration: none; }
        .btn-ghost:hover { background: #ffffff; color: #000; }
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
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-sporty text-white">
                    <div class="card-body p-5">
                        <h3 class="font-oswald border-bottom border-secondary pb-3 mb-4 text-warning">EDIT DATA LAPANGAN</h3>

                        <form action="/lapangan/update/<?= $lapangan['id']; ?>" method="post" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label class="form-label">NAMA LAPANGAN</label>
                                <input type="text" name="nama_lapangan" class="form-control" value="<?= esc($lapangan['nama_lapangan']); ?>" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">TIPE LAPANGAN</label>
                                <select name="tipe_lapangan" class="form-select" required>
                                    <option value="Indoor" <?= $lapangan['tipe_lapangan'] == 'Indoor' ? 'selected' : ''; ?>>INDOOR</option>
                                    <option value="Outdoor" <?= $lapangan['tipe_lapangan'] == 'Outdoor' ? 'selected' : ''; ?>>OUTDOOR</option>
                                    <option value="Vinyl" <?= $lapangan['tipe_lapangan'] == 'Vinyl' ? 'selected' : ''; ?>>VINYL</option>
                                    <option value="Sintetis" <?= $lapangan['tipe_lapangan'] == 'Sintetis' ? 'selected' : ''; ?>>SINTETIS</option>
                                </select>
                            </div>

                            <div class="mb-5 bg-dark p-3 border border-secondary">
                                <label class="form-label text-white">GAMBAR SAAT INI</label><br>
                                <img src="/uploads/<?= $lapangan['gambar']; ?>" class="img-thumbnail border-secondary bg-black mb-3" style="max-height: 200px;"><br>
                                
                                <label class="form-label text-warning mb-1">GANTI GAMBAR (Opsional)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                <div class="form-text text-secondary mt-1"><small>Biarkan kosong jika tidak ingin mengubah gambar.</small></div>
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top border-secondary">
                                <a href="/lapangan" class="btn btn-ghost">BATAL</a>
                                <button type="submit" class="btn btn-yellow">SIMPAN PERUBAHAN</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>