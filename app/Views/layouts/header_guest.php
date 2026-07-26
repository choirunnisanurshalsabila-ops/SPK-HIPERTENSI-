<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERHATI - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <style>
        body { /* background besar */
            font-family: 'Inter', sans-serif;
            background: #f6f3f3ff;
            color: #1e293b;
            margin: 0;
            padding: 0;
            
        }

        /* Navbar */
        .navbar { style="background: url('<?= base_url('assets/img/bg-login.jpg') ?>') no-repeat center center; 
            background-size: cover; 
            color: #fff;”

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .navbar .btn {
            font-weight: 600;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
            padding: 6rem 1rem 5rem;
            text-align: center;
            border-radius: 1rem;
            margin: 2rem 0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            top: -50px;
            left: -50px;
            animation: float 6s infinite ease-in-out;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            animation: float 8s infinite ease-in-out alternate;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .hero h1 {
            font-weight: 700;
            font-size: 3rem;
            text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.2);
        }

        .hero p {
            font-size: 1.2rem;
            margin-top: 1rem;
        }

        .section-title {
            text-align: center;
            margin: 3rem 0 2rem;
            font-weight: 700;
            font-size: 1.8rem;
            color: #1e293b;
            position: relative;
        }

        .section-title::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            background-color: #3b82f6;
            margin: 8px auto 0;
            border-radius: 2px;
        }

        .card-info {
            border-radius: 1rem;
            padding: 2rem 1.5rem;
            background: linear-gradient(135deg, #ffffff, #fef9f9);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
        }

        .card-info:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .card-info i {
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 1rem;
            transition: transform 0.3s, color 0.3s;
        }

        .card-info:hover i {
            transform: scale(1.2) rotate(10deg);
            color: #3b82f6;
        }

        .card-info h5 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">SIPERHATI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == '' ? 'text-primary fw-bold' : 'text-dark' ?>"
                            href="<?= base_url('/') ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= service('uri')->getSegment(1) == 'statistik' ? 'text-primary fw-bold' : 'text-dark' ?>"
                            href="<?= base_url('/statistik') ?>">Statistik Kasus</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="<?= base_url('/login') ?>" class="btn btn-primary">
                            <i class="fa fa-right-to-bracket me-1"></i> Login
                        </a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>