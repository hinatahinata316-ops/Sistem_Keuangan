
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Keuangan Maulida</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #101c3a, #193b70, #2878bd);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            animation: muncul .6s ease;
        }

        @keyframes muncul {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background: linear-gradient(135deg, #163b70, #2878bd);
            color: white;
            text-align: center;
            padding: 38px 25px;
        }

        .logo {
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
        }

        .login-header h4 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .login-header small {
            color: #dcecff;
            font-size: 13px;
        }

        .login-body {
            padding: 35px;
        }

        .welcome-title {
            color: #1b2c49;
            font-weight: 700;
            font-size: 23px;
            margin-bottom: 7px;
        }

        .welcome-text {
            color: #8a94a6;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-label {
            color: #344563;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .input-group {
            border: 1px solid #dce3ed;
            border-radius: 10px;
            overflow: hidden;
            transition: .3s;
        }

        .input-group:focus-within {
            border-color: #2878bd;
            box-shadow: 0 0 0 3px rgba(40,120,189,.12);
        }

        .input-group-text {
            background: white;
            border: none;
            color: #8290a5;
            padding-left: 15px;
        }

        .form-control {
            border: none;
            padding: 13px 10px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .password-toggle {
            background: white;
            border: none;
            padding: 0 15px;
            color: #8290a5;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 15px;
            background: linear-gradient(135deg, #1b4f91, #3186cf);
            box-shadow: 0 5px 15px rgba(40,120,189,.2);
            transition: .3s;
        }

        .btn-login:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(40,120,189,.3);
        }

        .login-footer {
            text-align: center;
            padding: 0 20px 25px;
            color: #a0a9b7;
            font-size: 12px;
        }

        .alert {
            font-size: 13px;
            border-radius: 10px;
        }

        @media(max-width: 480px) {
            .login-body {
                padding: 28px 23px;
            }

            .login-header {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="login-header">

        <div class="logo">
            <i class="bi bi-wallet2"></i>
        </div>

        <h4>Sistem Keuangan</h4>

        <small>Toko Sembako Maulida</small>

    </div>

    <div class="login-body">

        <h3 class="welcome-title">
            Selamat Datang!
        </h3>

        <p class="welcome-text">
            Silakan login untuk mengakses sistem keuangan.
        </p>

        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-circle me-2"></i>

                <?= $this->session->flashdata('error'); ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>

            </div>

        <?php endif; ?>

        <form action="<?= base_url('auth/login'); ?>" method="post">

            <div class="mb-4">

                <label class="form-label">
                    Username
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required>

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()">

                        <i class="bi bi-eye" id="eyeIcon"></i>

                    </button>

                </div>

            </div>

            <button type="submit" class="btn-login">

                <i class="bi bi-box-arrow-in-right me-2"></i>
                Login

            </button>

        </form>

    </div>

    <div class="login-footer">
        &copy; <?= date('Y'); ?> Toko Sembako Maulida.
        All Rights Reserved.
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function togglePassword() {

        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {

            password.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');

        } else {

            password.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');

        }
    }
</script>

</body>
</html>
