<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= 'SPK Hipertensi' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f9fafb;
            /* mirip bg-gray-50 di Tailwind */
            font-family: 'Inter', sans-serif;
        }

        .navbar {
            border-bottom: 1px solid #e5e7eb;
            /* mirip border-gray-200 */
        }

        .card {
            border: none;
            border-radius: 1rem;
            /* rounded-2xl */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            /* soft shadow */
        }


        .form-control {
            border-radius: 0.75rem;
            /* rounded-lg */
        }

        table {
            background-color: white;
            border-radius: 0.75rem;
            overflow: hidden;
        }

        table th {
            background-color: #f3f4f6;
            /* bg-gray-100 */
        }

        /* Style umum untuk semua tombol */
        .btn {
            border: none;
            border-radius: 0.75rem;
            /* rounded-lg */
            font-weight: 600;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Primary button */
        .btn-primary {
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            /* gradasi biru */
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            transform: translateY(-2px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Success button */
        .btn-success {
            background: linear-gradient(90deg, #22c55e, #16a34a);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(90deg, #16a34a, #15803d);
            transform: translateY(-2px);
        }

        .btn-success:active {
            transform: translateY(0);
        }

        /* Danger button */
        .btn-danger {
            background: linear-gradient(90deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(90deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
        }

        .btn-danger:active {
            transform: translateY(0);
        }

        /* Warning button */
        .btn-warning {
            background: linear-gradient(90deg, #facc15, #eab308);
            color: #1f2937;
            /* text-gray-800 */
        }

        .btn-warning:hover {
            background: linear-gradient(90deg, #eab308, #ca8a04);
            transform: translateY(-2px);
        }

        .btn-warning:active {
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">SIPERHATI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == 'dashboard' ? 'text-primary fw-bold' : '' ?>"
                            href="<?= base_url('/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == 'desa' ? 'text-primary fw-bold' : '' ?>"
                            href="<?= base_url('/desa') ?>">Desa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == 'kesehatan' ? 'text-primary fw-bold' : '' ?>"
                            href="<?= base_url('/kesehatan') ?>">Data Kasus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == 'ahp' ? 'text-primary fw-bold' : '' ?>"
                            href="<?= base_url('/ahp') ?>">Data Penilaian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == 'rangking' ? 'text-primary fw-bold' : '' ?>"
                            href="<?= base_url('/rangking') ?>">Hasil Akhir</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == 'users' ? 'text-primary fw-bold' : '' ?>"
                            href="<?= base_url('/users') ?>">Data Pengguna</a>
                    </li>
                </ul>

                <!-- User info & logout -->
                <ul class="navbar-nav ms-auto fw-semibold">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <li class="nav-item d-flex align-items-center me-3">
                            <span class="nav-link mb-0">Halo, <?= session()->get('name') ?></span>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="<?= base_url('/login') ?>" class="btn btn-primary btn-sm">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>




    <!-- Content -->
    <div class="container my-5">
        <div class="card p-4">