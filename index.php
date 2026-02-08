<?php
require_once 'config.php';

// Proses pendaftaran hanya jika tab=daftar dan metode POST
if (isset($_GET['tab']) && $_GET['tab'] === 'daftar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $nama && $password) {
        // ⚠️ Catatan: MD5 tidak aman. Untuk produksi, ganti dengan password_hash().
        $pass = md5($password);
        $stmt = $conn->prepare("INSERT INTO users (username, nama_lengkap, password) VALUES (?, ?, ?)");
        if ($stmt && $stmt->execute([$username, $nama, $pass])) {
            $success = true;
        } else {
            $error = "Gagal: username mungkin sudah digunakan.";
        }
    } else {
        $error = "Semua field wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Perpustakaan Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f1f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }

        .auth-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .auth-banner {
            background: linear-gradient(to bottom right, #4f46e5, #6366f1);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            min-width: 300px;
        }

        .auth-banner i {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .auth-banner h2 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .auth-form {
            padding: 50px 40px;
            width: 100%;
        }

        .auth-form h2 {
            font-size: 1.8rem;
            color: #0f172a;
            margin-bottom: 24px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .btn-auth {
            width: 100%;
            padding: 14px;
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-auth:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }

        .switch-link {
            text-align: center;
            margin-top: 20px;
            color: #64748b;
        }

        .switch-link a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
        }

        .switch-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .alert.success {
            background: #dcfce7;
            color: #16a34a;
        }

        .alert.error {
            background: #fee2e2;
            color: #ef4444;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }
            .auth-banner {
                min-width: auto;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-banner">
        <i class="fas fa-book-open"></i>
        <h2>Perpustakaan Digital</h2>
        <p>Sistem peminjaman buku berbasis web untuk sekolah</p>
    </div>

    <div class="auth-form">
        <?php if (isset($_GET['tab']) && $_GET['tab'] == 'daftar'): ?>
            <h2><i class="fas fa-user-plus"></i> Daftar Akun</h2>

            <?php if (isset($success)): ?>
                <div class="alert success">✅ Pendaftaran berhasil! Silakan login.</div>
            <?php elseif (isset($error)): ?>
                <div class="alert error">❌ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-auth"><i class="fas fa-user-plus"></i> Daftar</button>
            </form>

            <div class="switch-link">
                Sudah punya akun? <a href="index.php">Login di sini</a>
            </div>

        <?php else: ?>
            <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert error">❌ Username atau password salah!</div>
            <?php endif; ?>

            <form method="POST" action="proses.php?action=login">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-auth"><i class="fas fa-sign-in-alt"></i> Masuk</button>
            </form>
            <div class="switch-link">
                Belum punya akun? <a href="?tab=daftar">Daftar sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>