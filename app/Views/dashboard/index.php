<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Timer - RF Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #121212; /* Tema gelap untuk keseluruhan web */
            font-family: 'Montserrat', sans-serif;
            color: #ffffff;
        }

        /* Trik untuk membuat efek diagonal merah & background stadion */
        .hero-section {
            position: relative;
            background: url('https://images.unsplash.com/photo-1504450758481-7338eba7524a?q=80&w=2069&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            min-height: 450px;
            overflow: hidden;
        }

        /* Overlay potongan miring warna merah */
        .hero-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            /* 110deg mengatur kemiringan, 55% mengatur batas potongannya */
            background: linear-gradient(110deg, rgba(227, 24, 55, 0.95) 55%, rgba(0, 0, 0, 0.7) 55%);
        }

        .hero-content {
            position: relative;
            z-index: 2; /* Agar konten ada di atas overlay merah */
        }

        /* Typography */
        h1, h2, h3, h4, .font-oswald {
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
        }

        .navbar {
            background-color: transparent !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .nav-link {
            color: #ffffff !important;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #e31837 !important;
        }

        /* Tombol Transparan (Ghost Button) ala referensi */
        .btn-ghost {
            border: 2px solid #ffffff;
            color: #ffffff;
            background: transparent;
            text-transform: uppercase;
            font-family: 'Oswald', sans-serif;
            letter-spacing: 2px;
            transition: 0.3s;
        }

        .btn-ghost:hover {
            background: #ffffff;
            color: #e31837;
        }

        /* Card Timer */
        .card-timer {
            background: rgba(30, 30, 30, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: 5px solid #e31837; /* Aksen merah di kiri */
            border-radius: 0; /* Kotak tegas tanpa sudut bulat */
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .timer-display {
            background-color: #000000;
            font-family: 'Courier New', Courier, monospace;
            letter-spacing: 4px;
            border: 1px solid #333;
        }

        /* Aksen pemain basket (Opsional, posisikan di kanan) */
        .player-image {
            position: absolute;
            bottom: 0;
            right: 15%;
            height: 110%;
            z-index: 1;
            pointer-events: none; /* Agar tidak menghalangi klik */
        }
    </style>
</head>

<body>

    <div class="hero-section">
        <div class="hero-overlay"></div>
        
        <img src="https://pngimg.com/uploads/basketball_player/basketball_player_PNG86.png" class="player-image opacity-75 d-none d-md-block" alt="Basketball Player">

        <div class="hero-content">
            <nav class="navbar navbar-expand-lg py-3">
                <div class="container">
                    <a class="navbar-brand font-oswald text-white fs-3" href="/dashboard">
                        <i class="bi bi-basketball text-light me-2"></i>RF SPORT
                    </a>
                    <button class="navbar-toggler border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <i class="bi bi-list text-white"></i>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav mx-auto">
                            <li class="nav-item"><a class="nav-link active font-oswald" href="/dashboard">DASHBOARD</a></li>
                            <li class="nav-item"><a class="nav-link font-oswald" href="/lapangan">MASTER LAPANGAN</a></li>
                        </ul>
                        <div class="d-flex text-white align-items-center">
                            <span class="me-4 font-oswald letter-spacing-1">HALO, <?= esc($username ?? 'ADMIN'); ?></span>
                            <a href="/logout" class="btn btn-outline-light btn-sm rounded-0 font-oswald" onclick="return confirm('Yakin ingin keluar?')">LOGOUT</a>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container mt-5 pt-4">
                <div class="row">
                    <div class="col-md-7">
                        <p class="text-white-50 font-oswald letter-spacing-2 mb-2">LIVE MONITORING SYSTEM</p>
                        <h1 class="display-3 fw-bold mb-4 text-white">
                            PAPAN SKOR & TIMER<br>
                            <span style="color: #212529;">PERTANDINGAN</span>
                        </h1>
                        <a href="/sewa/create" class="btn btn-ghost px-5 py-3 mt-3">
                            BUKA SEWA BARU <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5 mb-5 position-relative" style="z-index: 3;">
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success bg-dark border-success text-success rounded-0" role="alert">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (empty($sewa_aktif)): ?>
                <div class="col-12 mt-3">
                    <div class="text-center py-5 border border-secondary" style="background: rgba(0,0,0,0.3);">
                        <i class="bi bi-stopwatch text-secondary" style="font-size: 4rem;"></i>
                        <h3 class="font-oswald mt-3 text-white-50">BELUM ADA PENYEWAAN AKTIF</h3>
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($sewa_aktif as $row): ?>
                <div class="col-md-6 mb-4">
                    <div class="card card-timer text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h3 class="card-title font-oswald text-white mb-0"><?= esc($row['nama_lapangan']); ?></h3>
                                    <p class="text-secondary mb-0 mt-1">Penyewa: <span class="text-white"><?= esc($row['nama_penyewa']); ?></span></p>
                                </div>
                                <span class="badge rounded-0 px-3 py-2 text-dark font-oswald" style="background: #e31837; color: white !important;"><?= esc($row['tipe_lapangan']); ?></span>
                            </div>

                            <div class="p-4 timer-display text-center mb-4 mt-3">
                                <p class="text-secondary font-oswald mb-2 fs-6">SISA WAKTU</p>
                                <h1 class="display-3 mb-0 countdown-timer text-warning"
                                    data-waktu-selesai="<?= $row['waktu_selesai']; ?>"
                                    data-nama-lapangan="<?= esc($row['nama_lapangan']); ?>"
                                    data-nama-penyewa="<?= esc($row['nama_penyewa']); ?>"
                                    style="text-shadow: 0 0 10px rgba(255,193,7,0.5);">
                                    --:--:--
                                </h1>
                            </div>

                            <a href="/sewa/selesaikan/<?= $row['id']; ?>" class="btn btn-outline-danger rounded-0 font-oswald w-100" onclick="return confirm('Hentikan waktu sewa ini secara manual?')">
                                HENTIKAN PERTANDINGAN
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="py-4" style="background-color: #e31837;">
        <div class="container d-flex justify-content-between align-items-center">
            <h5 class="font-oswald text-white mb-0">RF SPORT CENTER - PRAKTIKUM SISTEM MULTIMEDIA</h5>
        </div>
    </div>

    <script>
        function updateTimers() {
            const timers = document.querySelectorAll('.countdown-timer');

            timers.forEach(timer => {
                const stringWaktuSelesai = timer.getAttribute('data-waktu-selesai').replace(/-/g, '/');
                const endTime = new Date(stringWaktuSelesai).getTime();
                const now = new Date().getTime();
                const distance = endTime - now;

                const namaPenyewa = timer.getAttribute('data-nama-penyewa');
                const namaLapangan = timer.getAttribute('data-nama-lapangan');

                if (distance < 0) {
                    timer.innerHTML = "<span class='text-danger'>00:00:00</span>";
                    timer.style.textShadow = "0 0 15px rgba(220, 53, 69, 0.8)";
                    timer.classList.remove('text-warning');

                    if (!timer.hasAttribute('data-alert-habis')) {
                        alert(`🚨 WAKTU HABIS! 🚨\nSesi penyewaan untuk ${namaPenyewa} di ${namaLapangan} telah selesai.`);
                        timer.setAttribute('data-alert-habis', 'true');
                    }
                } else {
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    const fHours = hours.toString().padStart(2, '0');
                    const fMins = minutes.toString().padStart(2, '0');
                    const fSecs = seconds.toString().padStart(2, '0');

                    let displayTime = `${fHours}:${fMins}:${fSecs}`;

                    if (distance <= 600000) { 
                        timer.innerHTML = `<span style="color: #e31837;">${displayTime}</span>`;
                        timer.style.textShadow = "0 0 15px rgba(227, 24, 55, 0.8)";
                        timer.classList.remove('text-warning');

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

        setInterval(updateTimers, 1000);
        updateTimers();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>