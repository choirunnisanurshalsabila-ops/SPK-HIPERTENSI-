<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERHATI - SPK Hipertensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>

    <style>
        body { /* background besar */
            font-family: 'Inter', sans-serif;
            background-color: #f6f5f3ff; /* soft gray */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            
        }

        .card-login { /* background kecil */
            width: 380px;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border: none;
            background-color: #fff;

        }

        .card-login h2 {
            text-align: center;
            color: #3b82f6; /* primary soft */
            margin-bottom: 0.5rem;
        }

        .card-login p {
            text-align: center;
            color: #64748b; /* gray-500 */
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: 0.5rem;
            padding: 0.625rem 0.75rem;
            border: 1px solid #dae1cbff;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.2);
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .input-icon input {
            padding-left: 2.5rem;
        }

        .btn-primary {
            border-radius: 0.5rem;
            background-color: #3b82f6;
            border: none;
            font-weight: 600;
            padding: 0.625rem 1rem;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .alert {
            font-size: 0.85rem;
        }

        .footer-text {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.85rem;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="card card-login p-4">
        <h2>SIPERHATI</h2>
        <p>Sistem Penentuan Wilayah Risiko Hipertensi</p>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login/auth') ?>" method="post">
            <div class="mb-3 input-icon">
                <i class="fa fa-user"></i>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-4 input-icon">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="footer-text">© <?= date('Y') ?> SIPERHATI</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
