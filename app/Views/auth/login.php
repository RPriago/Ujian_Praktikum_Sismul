<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RF Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #121212;
            font-family: 'Montserrat', sans-serif;
            color: #ffffff;
            /* Latar belakang stadion */
            background: url('https://images.unsplash.com/photo-1504450758481-7338eba7524a?q=80&w=2069&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }

        /* Gradient gelap agar form login tetap mudah dibaca */
        .bg-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(227, 24, 55, 0.8) 0%, rgba(0, 0, 0, 0.9) 100%);
            z-index: -1;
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

        .card-sporty {
            background: rgba(20, 20, 20, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-top: 5px solid #e31837;
            /* Aksen merah di atas untuk card login */
            border-radius: 0;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.8);
        }

        /* Form Dark Mode */
        .form-label {
            font-family: 'Oswald', sans-serif;
            color: #adb5bd;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .form-control {
            background-color: #212529;
            color: #fff;
            border: 1px solid #495057;
            border-radius: 0;
            padding: 12px;
        }

        .form-control:focus {
            background-color: #2b3035;
            color: #fff;
            border-color: #e31837;
            box-shadow: 0 0 0 0.25rem rgba(227, 24, 55, 0.25);
        }

        /* Tombol Merah Khas RF Sport */
        .btn-red {
            background-color: #e31837;
            color: white;
            border: none;
            border-radius: 0;
            font-family: 'Oswald', sans-serif;
            letter-spacing: 2px;
            transition: 0.3s;
            padding: 14px;
            font-size: 1.1rem;
        }

        .btn-red:hover {
            background-color: #b0132b;
            color: white;
        }

        /* Logo Brand */
        .brand-logo {
            font-size: 2.8rem;
            font-weight: 700;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>

<body>
    <div class="bg-overlay"></div>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-6 col-lg-4">

            <div class="text-center mb-4">
                <div class="brand-logo font-oswald">
                    <i class="bi bi-basketball text-light me-2"></i>RF SPORT
                </div>
                <p class="text-white-50 font-oswald" style="letter-spacing: 2px; font-size: 0.9rem;">SELAMAT DATANG!</p>
            </div>

            <div class="card card-sporty text-white">
                <div class="card-body p-5">
                    <h4 class="text-center mb-4 font-oswald border-bottom border-secondary pb-3">SYSTEM LOGIN</h4>

                    <?php if (session()->getFlashdata('msg')): ?>
                        <div class="alert alert-danger bg-dark border-danger text-danger rounded-0 font-oswald mb-4" style="letter-spacing: 1px; font-size: 0.9rem;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('msg') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/process'); ?>" method="post">
                        <div class="mb-4">
                            <label for="username" class="form-label">USERNAME</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-secondary border-secondary rounded-0"><i class="bi bi-person-fill"></i></span>
                                <input type="text" name="username" class="form-control border-start-0" id="username" required autofocus placeholder="Masukkan username">
                            </div>
                        </div>
                        <div class="mb-5">
                            <label for="password" class="form-label">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-secondary border-secondary rounded-0"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password" class="form-control border-start-0" id="password" required placeholder="Masukkan password">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-red w-100">
                            LOGIN <i class="bi bi-arrow-right-circle ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>