<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mulai Sewa Baru - RF Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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

        /* Navbar */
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

        /* Card Sporty dengan aksen hijau (Start) */
        .card-sporty {
            background: rgba(30, 30, 30, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: 5px solid #198754;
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
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }

        .form-control:disabled,
        .form-select:disabled {
            background-color: #1a1d20;
            color: #6c757d;
            border-color: #495057;
            opacity: 1;
        }

        /* Styling khusus opsi dropdown saat dark mode */
        option {
            background-color: #212529;
            color: #fff;
        }

        option:disabled {
            color: #6c757d;
        }

        /* Tombol */
        .btn-green {
            background-color: #198754;
            color: white;
            border: none;
            border-radius: 0;
            font-family: 'Oswald', sans-serif;
            letter-spacing: 1px;
            transition: 0.3s;
            padding: 12px 24px;
            font-weight: bold;
        }

        .btn-green:hover {
            background-color: #146c43;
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
            color: #198754;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand font-oswald text-white fs-4" href="/dashboard">
                <i class="bi bi-basketball text-light me-2"></i>RF SPORT
            </a>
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
            <div class="col-md-7">
                <div class="card card-sporty text-white">
                    <div class="card-body p-5">
                        <div class="d-flex align-items-center border-bottom border-secondary pb-3 mb-4">
                            <i class="bi bi-play-circle-fill text-success fs-2 me-3"></i>
                            <h3 class="font-oswald text-success mb-0">MULAI TRANSAKSI SEWA</h3>
                        </div>

                        <form action="/sewa/store" method="post">

                            <div class="mb-4">
                                <label class="form-label">TIPE LAPANGAN</label>
                                <select id="pilih_tipe" class="form-select" required>
                                    <option value="" class="text-muted">-- PILIH TIPE LAPANGAN --</option>
                                    <option value="Indoor">INDOOR</option>
                                    <option value="Outdoor">OUTDOOR</option>
                                    <option value="Vinyl">VINYL</option>
                                    <option value="Sintetis">SINTETIS</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">PILIH LAPANGAN</label>
                                <select name="lapangan_id" id="pilih_lapangan" class="form-select" required disabled>
                                    <option value="" class="text-muted">-- SILAKAN PILIH TIPE DULU --</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">NAMA PENYEWA / TIM</label>
                                <input type="text" name="nama_penyewa" class="form-control" required placeholder="Contoh: TIM BASKET JAYA">
                            </div>

                            <div class="mb-5">
                                <label class="form-label">DURASI SEWA (JAM)</label>
                                <div class="input-group">
                                    <input type="number" name="durasi_jam" class="form-control" min="1" max="12" required placeholder="Contoh: 2">
                                    <span class="input-group-text bg-dark text-white border-secondary font-oswald rounded-0">JAM</span>
                                </div>
                                <div class="form-text text-secondary mt-2"><small>Masukkan durasi berupa angka (1 hingga 12 jam).</small></div>
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top border-secondary">
                                <a href="/dashboard" class="btn btn-ghost">KEMBALI</a>
                                <button type="submit" id="btn_submit" class="btn btn-green" disabled>
                                    <i class="bi bi-stopwatch me-2"></i>MULAI WAKTU!
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mengambil data lapangan dari backend
        const dataLapangan = <?= json_encode($lapangan) ?>;

        // Mengenali semua elemen form
        const selectTipe = document.getElementById('pilih_tipe');
        const selectLapangan = document.getElementById('pilih_lapangan');
        const inputNama = document.querySelector('input[name="nama_penyewa"]');
        const inputDurasi = document.querySelector('input[name="durasi_jam"]');
        const btnSubmit = document.getElementById('btn_submit');

        // Fungsi pusat untuk mengecek apakah SEMUA kolom sudah terisi
        function checkFormValidity() {
            const isLapanganSelected = selectLapangan.value !== "";
            const isNamaFilled = inputNama.value.trim() !== "";
            const isDurasiFilled = inputDurasi.value !== "" && parseInt(inputDurasi.value) > 0;

            // Jika ketiga syarat terpenuhi, nyalakan tombol. Jika tidak, matikan.
            if (isLapanganSelected && isNamaFilled && isDurasiFilled) {
                btnSubmit.disabled = false;
            } else {
                btnSubmit.disabled = true;
            }
        }

        // Logika Dropdown Bertingkat
        selectTipe.addEventListener('change', function() {
            const tipeDipilih = this.value;

            // Reset dropdown kedua
            selectLapangan.innerHTML = '<option value="" class="text-muted">-- PILIH LAPANGAN TERSEDIA --</option>';

            if (tipeDipilih === "") {
                selectLapangan.innerHTML = '<option value="" class="text-muted">-- SILAKAN PILIH TIPE DULU --</option>';
                selectLapangan.disabled = true;
            } else {
                // Filter lapangan sesuai tipe
                const lapanganCocok = dataLapangan.filter(lapangan => lapangan.tipe_lapangan === tipeDipilih);

                if (lapanganCocok.length === 0) {
                    selectLapangan.innerHTML = `<option value="" disabled selected class="text-danger fw-bold">-- MAAF, LAPANGAN ${tipeDipilih.toUpperCase()} SEDANG PENUH --</option>`;
                    selectLapangan.disabled = true;
                } else {
                    selectLapangan.disabled = false;
                    lapanganCocok.forEach(lapangan => {
                        const opsiBaru = document.createElement('option');
                        opsiBaru.value = lapangan.id;
                        opsiBaru.textContent = `${lapangan.nama_lapangan} (${lapangan.tipe_lapangan})`;
                        selectLapangan.appendChild(opsiBaru);
                    });
                }
            }

            // Panggil validasi setiap kali tipe diubah (karena lapangan pasti ter-reset)
            checkFormValidity();
        });

        // Pasang "CCTV" (Event Listener) ke semua kolom input lainnya
        selectLapangan.addEventListener('change', checkFormValidity);
        inputNama.addEventListener('input', checkFormValidity); // 'input' mendeteksi setiap ketikan keyboard
        inputDurasi.addEventListener('input', checkFormValidity);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>