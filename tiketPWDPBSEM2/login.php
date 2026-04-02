<?php
session_start();

$users = ['admin' => 'admin123', 'user' => 'user123'];
$error = $success = $username = '';

if (isset($_GET['logout'])) {
    $success = 'Anda telah berhasil logout.';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi';
    } elseif (!isset($users[$username])) {
        $error = 'Username tidak terdaftar';
    } elseif ($users[$username] !== $password) {
        $error = 'Password salah';
    } else {
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
        header('Location: tiket.php');
        exit;
    }
}

if (isset($_SESSION['username'])) {
    header('Location: tiket.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pemesanan Tiket</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #dbeafe;
            --success: #16a34a;
            --error: #dc2626;
            --light: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.15);
            padding: 40px 32px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-icon {
            font-size: 48px;
            margin-bottom: 16px;
            display: block;
        }

        .logo-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
        }

        .logo-subtitle {
            font-size: 14px;
            color: var(--text-muted);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 11px 13px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: var(--light);
            color: var(--text);
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 24px 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .divider::before { margin-right: 10px; }
        .divider::after { margin-left: 10px; }

        .demo-box {
            background: linear-gradient(135deg, var(--primary-light) 0%, #e0f2fe 100%);
            border: 1px solid var(--primary);
            border-radius: 8px;
            padding: 14px;
            font-size: 13px;
        }

        .demo-title {
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .demo-account {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 8px;
        }

        .demo-item {
            background: white;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        .demo-item-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .demo-item-code {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: var(--text);
            word-break: break-all;
        }

        @media (max-width: 480px) {
            .login-wrapper { padding: 16px; }
            .login-card { padding: 28px 20px; }
            .logo-title { font-size: 22px; }
            .demo-account { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="logo-section">
                <span class="logo-icon">✈️</span>
                <h1 class="logo-title">Tiket Pesawat</h1>
                <p class="logo-subtitle">Sistem Pemesanan Tiket Online</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <span>⚠</span>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <span>✓</span>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        name="username" 
                        value="<?= htmlspecialchars($username) ?>" 
                        required 
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        class="form-control" 
                        name="password" 
                        required
                    >
                </div>

                <button type="submit" name="login" class="btn-login">Masuk Sekarang</button>
            </form>

            <div class="divider">Demo</div>

            <div class="demo-box">
                <div class="demo-title">📋 Akun Demo</div>
                <div class="demo-account">
                    <div class="demo-item">
                        <div class="demo-item-label">Admin</div>
                        <div class="demo-item-code">admin<br>admin123</div>
                    </div>
                    <div class="demo-item">
                        <div class="demo-item-label">User</div>
                        <div class="demo-item-code">user<br>user123</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
