
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin SIMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/sima.css') ?>" rel="stylesheet">

    <style>
        body {
            background: #F8F6FC;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(80,60,110,.10);
        }

        .login-logo {
            color: #7865A8;
            font-size: 30px;
            font-weight: bold;
        }

        .btn-lavender {
            background: #7865A8;
            color: white;
        }

        .btn-lavender:hover {
            background: #66528F;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="login-logo">SIMA</div>
        <h4 class="fw-bold mt-2">Login Administrator</h4>
        <p class="text-muted">Silakan masuk ke akun Admin</p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('auth/proses_login') ?>" method="post">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username"
                class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                class="form-control" required>
        </div>

        <button type="submit" class="btn btn-lavender w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>
