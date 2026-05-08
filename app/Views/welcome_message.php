<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - RF Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #121212; color: #fff; font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        
        .hero-section {
            position: relative;
            background: url('https://images.unsplash.com/photo-1504450758481-7338eba7524a?q=80&w=2069&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            height: 100vh; /* Tampil penuh satu layar */
            display: flex;
            align-items: center;
        }

        .hero-overlay {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(110deg, rgba(227, 24, 55, 0.95) 55%, rgba(0, 0, 0, 0.7) 55%);
        }

        .font-oswald { font-family: 'Oswald', sans-serif; }
        
        .btn-ghost {
            border: 2px solid #ffffff; color: #ffffff; background: transparent;
            border-radius: 0; font-family: 'Oswald', sans-serif; letter-spacing: 2px;
            transition: 0.3s; padding: 15px 40px; font-size: 1.2rem;
            text-decoration: none; display: inline-block;
        }
        .btn-ghost:hover { background: #ffffff; color: #e31837; }
    </style>
</head>

<body>
    <div class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container position-relative z-3">
            <div class="row">
                <div class="col-md-8">
                    <p class="font-oswald letter-spacing-2 mb-2" style="color: #ffc107; font-size: 1.2rem;">SISTEM MULTIMEDIA - PROJECT BASE</p>
                    <h1 class="display-1 fw-bold text-white font-oswald text-uppercase" style="line-height: 1;">
                        RF SPORT<br>
                        <span class="text-dark">CENTER.</span>
                    </h1>
                    <p class="mt-4 mb-5 fs-5 w-75">Sistem informasi manajemen penyewaan lapangan olahraga. Dilengkapi dengan fitur pemantauan Live Timer untuk memudahkan pengelolaan waktu lapangan.</p>
                    
                    <a href="/auth/process" class="btn-ghost">
                        MASUK SEBAGAI ADMIN &#8594;
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>