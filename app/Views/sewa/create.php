<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mulai Sewa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">🏀 Padel & Basket System</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard (Timer)</a></li>
                    <li class="nav-item"><a class="nav-link" href="/lapangan">Master Lapangan</a></li>
                </ul>
                <div class="d-flex text-white align-items-center">
                    <span class="me-3">Halo, <strong><?= esc($username); ?></strong></span>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Mulai Transaksi Sewa Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="/sewa/store" method="post">
                            <div class="mb-3">
                                <label class="form-label">Pilih Lapangan</label>
                                <select name="lapangan_id" class="form-select" required>
                                    <option value="">-- Silakan Pilih --</option>
                                    <?php foreach ($lapangan as $l): ?>
                                        <option value="<?= $l['id'] ?>"><?= esc($l['nama_lapangan']) ?> (<?= esc($l['tipe_lapangan']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Penyewa / Tim</label>
                                <input type="text" name="nama_penyewa" class="form-control" required placeholder="Contoh: Tim Budi">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Durasi Sewa (Jam)</label>
                                <input type="number" name="durasi_jam" class="form-control" min="1" max="12" required placeholder="Contoh: 2">
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="/dashboard" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-success px-4">Mulai Waktu!</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>