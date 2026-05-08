<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Timer - Sewa Lapangan</title>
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
            <h2>Dashboard Live Timer</h2>
            <a href="/sewa/create" class="btn btn-success btn-lg">+ Mulai Sewa Baru</a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="row">
            <?php if (empty($sewa_aktif)): ?>
                <div class="col-12 text-center text-muted mt-5">
                    <h4>Belum ada penyewaan yang sedang berjalan saat ini.</h4>
                </div>
            <?php endif; ?>

            <?php foreach ($sewa_aktif as $row): ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0 border-start border-primary border-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h4 class="card-title text-primary mb-0"><?= esc($row['nama_lapangan']); ?></h4>
                                <span class="badge bg-secondary"><?= esc($row['tipe_lapangan']); ?></span>
                            </div>
                            <p class="text-muted mb-3">Penyewa: <strong><?= esc($row['nama_penyewa']); ?></strong> (<?= $row['durasi_jam'] ?> Jam)</p>

                            <div class="p-3 bg-dark text-white rounded text-center mb-3">
                                <h5 class="mb-1 text-light">Sisa Waktu:</h5>
                                <h2 class="display-5 mb-0 fw-bold countdown-timer"
                                    data-waktu-selesai="<?= $row['waktu_selesai']; ?>"
                                    data-nama-lapangan="<?= esc($row['nama_lapangan']); ?>"
                                    data-nama-penyewa="<?= esc($row['nama_penyewa']); ?>">
                                    Menghitung...
                                </h2>
                            </div>

                            <div class="text-end">
                                <a href="/sewa/selesaikan/<?= $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hentikan waktu sewa ini secara manual?')">Selesaikan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        function updateTimers() {
            const timers = document.querySelectorAll('.countdown-timer');

            timers.forEach(timer => {
                // Ambil waktu selesai dari database dan ubah ke format waktu JavaScript
                const stringWaktuSelesai = timer.getAttribute('data-waktu-selesai').replace(/-/g, '/');
                const endTime = new Date(stringWaktuSelesai).getTime();
                const now = new Date().getTime();

                // Hitung selisih waktu
                const distance = endTime - now;

                const namaPenyewa = timer.getAttribute('data-nama-penyewa');
                const namaLapangan = timer.getAttribute('data-nama-lapangan');

                if (distance < 0) {
                    // JIKA WAKTU HABIS
                    timer.innerHTML = "<span class='text-danger'>WAKTU HABIS!</span>";

                    // Munculkan notifikasi alert 1 kali saja
                    if (!timer.hasAttribute('data-alert-habis')) {
                        alert(`🚨 WAKTU HABIS! 🚨\nSesi penyewaan untuk ${namaPenyewa} di ${namaLapangan} telah selesai.`);
                        timer.setAttribute('data-alert-habis', 'true');
                    }
                } else {
                    // KONVERSI MILIDETIK KE JAM, MENIT, DETIK
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    // Format angka agar selalu 2 digit (contoh: 09 bukan 9)
                    const fHours = hours.toString().padStart(2, '0');
                    const fMins = minutes.toString().padStart(2, '0');
                    const fSecs = seconds.toString().padStart(2, '0');

                    let displayTime = `${fHours}:${fMins}:${fSecs}`;

                    // PERINGATAN JIKA SISA WAKTU 10 MENIT ATAU KURANG (<= 600000 milidetik)
                    if (distance <= 600000) {
                        timer.innerHTML = `<span class='text-warning'>${displayTime}</span>`;

                        if (!timer.hasAttribute('data-alert-warning')) {
                            alert(`⚠️ PERINGATAN!\nWaktu tersisa kurang dari 10 Menit untuk ${namaPenyewa} (${namaLapangan}).`);
                            timer.setAttribute('data-alert-warning', 'true');
                        }
                    } else {
                        timer.innerHTML = displayTime;
                    }
                }
            });
        }

        // Jalankan fungsi updateTimers setiap 1 detik
        setInterval(updateTimers, 1000);
        // Panggil sekali di awal agar tidak delay 1 detik saat baru load
        updateTimers();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>