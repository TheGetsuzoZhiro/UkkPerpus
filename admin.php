<?php
require_once 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}
$menu = $_GET['menu'] ?? 'home';

// Mapping ikon untuk judul
$icons = [
    'home' => 'fas fa-chart-line',
    'buku' => 'fas fa-book-open',
    'anggota' => 'fas fa-users',
    'transaksi' => 'fas fa-exchange-alt'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8fafc;
            color: #0f172a;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #1e293b;
            color: #f1f5f9;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: fixed;
            height: 100vh;
            z-index: 100;
            box-shadow: 4px 0 12px rgba(0,0,0,0.1);
        }
        .logo {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #cbd5e1;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: #cbd5e1;
            border-radius: 10px;
            transition: all 0.25s ease;
            font-weight: 500;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #334155;
            color: white;
        }
        .sidebar a i { width: 20px; text-align: center; }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 32px;
            background: white;
            min-height: 100vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .page-title i {
            color: #4f46e5;
        }

        .header span {
            color: #64748b;
            font-weight: 500;
        }

        .container {
            max-width: 1000px;
        }

        /* ANIMATIONS */
        @keyframes titleSlide {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .page-title, .stats-grid, .max-w-500, table, form, .search-box {
            animation: titleSlide 0.6s ease-out forwards;
            opacity: 0;
        }
        .page-title { animation-delay: 0s !important; }
        .stats-grid { animation-delay: 0.2s; }
        .max-w-500, table, form, .search-box { animation-delay: 0.3s; }

        /* CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }
        .dashboard-card {
            background: white;
            border-radius: 18px;
            padding: 28px;
            text-align: center;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: inherit;
            border: 1px solid #e2e8f0;
        }
        .dashboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
            border-color: #cbd5e1;
        }
        .dashboard-card i {
            font-size: 2.4rem;
            margin-bottom: 14px;
            display: block;
        }
        .dashboard-card h3 {
            margin: 10px 0 6px;
            font-weight: 700;
            font-size: 1.15rem;
            color: #1e293b;
        }
        .dashboard-card p {
            color: #64748b;
            font-size: 1rem;
            font-weight: 500;
        }

        /* FORM & INPUT */
        .max-w-500 {
            max-width: 520px;
        }
        input[type="text"],
        input[type="password"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 12px 16px;
            margin: 8px 0;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            color: #1e293b;
            transition: all 0.2s;
        }
        input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        /* BUTTONS */
        button[type="submit"],
        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #4f46e5, #6366f1);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        button[type="submit"]:hover,
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
        }
        .btn-primary {
            display: inline-flex;
            width: auto;
            padding: 10px 18px;
            margin-bottom: 20px;
        }

        .btn-link {
            display: inline-block;
            margin-top: 18px;
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .btn-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        /* SEARCH BOX */
        .search-box {
            position: relative;
            margin: 20px 0 24px;
            max-width: 520px;
        }
        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .search-box input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        thead {
            background: #f8fafc;
        }
        th {
            font-weight: 600;
            color: #334155;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-badge.dipinjam { background: #fee2e2; color: #ef4444; }
        .status-badge.dikembalikan { background: #dcfce7; color: #16a34a; }

        .action {
            margin-right: 10px;
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s;
        }
        .action:hover {
            color: #4f46e5;
        }
        .delete:hover {
            color: #ef4444;
        }

        /* CUSTOM DROPDOWN */
        .custom-dropdown {
            position: relative;
            margin: 16px 0 24px;
        }
        .dropdown-header {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: white;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            color: #64748b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.25s ease;
        }
        .dropdown-list {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            margin: 8px 0 0;
            padding: 0;
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
            z-index: 1000;
            max-height: 220px;
            overflow-y: auto;
            list-style: none;
            display: none;
        }
        .dropdown-list li {
            padding: 14px 16px;
            cursor: pointer;
            color: #1e293b;
            transition: all 0.2s ease;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }
            .sidebar span { display: none; }
            .logo span { display: none; }
            .main-content {
                margin-left: 70px;
                padding: 20px;
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .max-w-500, .search-box {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">
        <i class="fas fa-book"></i> <span>Perpustakaan</span>
    </div>
    <a href="?menu=home" class="<?= $menu == 'home' ? 'active' : '' ?>">
        <i class="fas fa-home"></i> <span>Dashboard</span>
    </a>
    <a href="?menu=buku" class="<?= $menu == 'buku' ? 'active' : '' ?>">
        <i class="fas fa-book-open"></i> <span>Kelola Buku</span>
    </a>
    <a href="?menu=anggota" class="<?= $menu == 'anggota' ? 'active' : '' ?>">
        <i class="fas fa-users"></i> <span>Kelola Anggota</span>
    </a>
    <a href="?menu=transaksi" class="<?= $menu == 'transaksi' ? 'active' : '' ?>">
        <i class="fas fa-exchange-alt"></i> <span>Transaksi</span>
    </a>
    <a href="logout.php" style="margin-top: auto;">
        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="header">
        <h1 class="page-title">
            <i class="<?= $icons[$menu] ?? 'fas fa-home' ?>"></i>
            <?php
            $titles = [
                'home' => 'Dashboard Admin',
                'buku' => 'Kelola Buku',
                'anggota' => 'Kelola Anggota',
                'transaksi' => 'Riwayat Transaksi'
            ];
            echo $titles[$menu] ?? 'Dashboard Admin';
            ?>
        </h1>
        <span>Halo, Admin</span>
    </div>

    <div class="container">
        <?php if (!empty($_SESSION['error'])): ?>
        <div style="
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #b91c1c;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-weight: 500;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.1);
        ">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if ($menu == 'home'): ?>
            <h2 class="page-title" style="font-size: 1.4rem; margin-top: 12px; animation-delay: 0.1s;">
                Selamat datang di Perpustakaan Digital
            </h2>
            <p style="color: #64748b; margin-top: 8px; font-size: 1.05rem; animation: titleSlide 0.6s ease-out 0.2s forwards; opacity: 0;">
                Kelola buku, anggota, dan transaksi dengan mudah.
            </p>

            <div class="stats-grid">
                <a href="?menu=buku" class="dashboard-card">
                    <i class="fas fa-book-open" style="color:#4f46e5;"></i>
                    <h3>Buku</h3>
                    <p><?= $conn->query("SELECT COUNT(*) as total FROM buku")->fetch_assoc()['total'] ?> tersedia</p>
                </a>
                <a href="?menu=anggota" class="dashboard-card">
                    <i class="fas fa-users" style="color:#10b981;"></i>
                    <h3>Anggota</h3>
                    <p><?= $conn->query("SELECT COUNT(*) as total FROM users WHERE role='user'")->fetch_assoc()['total'] ?> orang</p>
                </a>
                <a href="?menu=transaksi" class="dashboard-card">
                    <i class="fas fa-exchange-alt" style="color:#ef4444;"></i>
                    <h3>Transaksi</h3>
                    <p><?= $conn->query("SELECT COUNT(*) as total FROM peminjaman")->fetch_assoc()['total'] ?> catatan</p>
                </a>
            </div>

        <?php elseif ($menu == 'buku'): ?>
            <?php if (isset($_GET['edit'])):
                $b = $conn->query("SELECT * FROM buku WHERE id_buku = " . (int)$_GET['edit'])->fetch_assoc();
            ?>
                <h3 class="page-title"><i class="fas fa-edit"></i> <?= $b ? 'Edit Buku' : 'Tambah Buku Baru' ?></h3>
                <form method="POST" action="proses.php?action=simpan_buku" class="max-w-500">
                    <input type="hidden" name="id_buku" value="<?= $b['id_buku'] ?? '' ?>">
                    <input type="text" name="judul" placeholder="Judul Buku" value="<?= htmlspecialchars($b['judul'] ?? '') ?>" required>
                    <input type="text" name="penulis" placeholder="Penulis" value="<?= htmlspecialchars($b['penulis'] ?? '') ?>">
                    <input type="text" name="penerbit" placeholder="Penerbit" value="<?= htmlspecialchars($b['penerbit'] ?? '') ?>">
                    <input type="number" name="tahun" placeholder="Tahun Terbit" value="<?= $b['tahun_terbit'] ?? '' ?>">
                    <input type="number" name="stok" placeholder="Stok" value="<?= $b['stok'] ?? 1 ?>" min="1">
                    <button type="submit"><i class="fas fa-save"></i> Simpan</button>
                    <a href="?menu=buku" class="btn-link">← Batal</a>
                </form>
            <?php else: ?>
                <a href="?menu=buku&edit=0" class="btn-primary">
                    <i class="fas fa-plus"></i> Tambah Buku
                </a>

                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchBuku" placeholder="Cari judul atau penulis...">
                </div>

                <table id="tableBuku">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $buku = $conn->query("SELECT * FROM buku");
                        while ($b = $buku->fetch_assoc()): ?>
                        <tr data-judul="<?= htmlspecialchars(strtolower($b['judul'])) ?>" data-penulis="<?= htmlspecialchars(strtolower($b['penulis'])) ?>">
                            <td><?= htmlspecialchars($b['judul']) ?></td>
                            <td><?= htmlspecialchars($b['penulis']) ?></td>
                            <td><?= $b['stok'] ?></td>
                            <td>
                                <a href="?menu=buku&edit=<?= $b['id_buku'] ?>" class="action"><i class="fas fa-edit"></i></a>
                                <a href="proses.php?action=hapus_buku&id=<?= $b['id_buku'] ?>" class="action delete" onclick="return confirm('Hapus buku ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        <?php elseif ($menu == 'anggota'): ?>
    <?php if (isset($_GET['edit'])):
        $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0):
    ?>
            <div style="color: #ef4444; padding: 20px;">ID anggota tidak valid.</div>
            <a href="?menu=anggota" class="btn-link">← Kembali ke Daftar</a>
        <?php else:
            $u_edit = $conn->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();
            if ($u_edit && $u_edit['role'] == 'user'):
        ?>
                <h3 class="page-title"><i class="fas fa-user-edit"></i> Edit Anggota</h3>
                <form method="POST" action="proses.php?action=edit_anggota" class="max-w-500">
                    <input type="hidden" name="id" value="<?= $u_edit['id'] ?>">
                    <input type="text" name="nama" placeholder="Nama Lengkap" value="<?= htmlspecialchars($u_edit['nama_lengkap']) ?>" required>
                    <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($u_edit['username']) ?>" required>
                    <input type="password" name="password" placeholder="Password baru (kosongkan jika tidak diubah)">
                    <button type="submit"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="?menu=anggota" class="btn-link">← Batal</a>
                </form>
            <?php else: ?>
                <div style="color: #ef4444; padding: 20px;">Anggota tidak ditemukan atau bukan pengguna biasa.</div>
                <a href="?menu=anggota" class="btn-link">← Kembali ke Daftar</a>
            <?php endif;
        endif;
    ?>
    <?php else: ?>
        <!-- MODE NORMAL: TAMBAH + DAFTAR -->
        <h3 class="page-title"><i class="fas fa-user-plus"></i> Tambah Anggota Baru</h3>
        <form method="POST" action="proses.php?action=tambah_anggota" class="max-w-500">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit"><i class="fas fa-user-plus"></i> Tambah Anggota</button>
        </form>

        <h3 class="mt-4 page-title"><i class="fas fa-list"></i> Daftar Anggota</h3>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchAnggota" placeholder="Cari nama atau username...">
        </div>
        <table id="tableAnggota">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $users = $conn->query("SELECT * FROM users WHERE role = 'user'");
                while ($u = $users->fetch_assoc()): ?>
                <tr data-nama="<?= htmlspecialchars(strtolower($u['nama_lengkap'])) ?>" data-username="<?= htmlspecialchars(strtolower($u['username'])) ?>">
                    <td><?= htmlspecialchars($u['nama_lengkap']) ?></td>
                    <td><?= $u['username'] ?></td>
                    <td>
                        <a href="?menu=anggota&edit=<?= $u['id'] ?>" class="action"><i class="fas fa-edit"></i></a>
                        <a href="proses.php?action=hapus_anggota&id=<?= $u['id'] ?>" class="action delete" onclick="return confirm('Hapus anggota ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>

        <?php elseif ($menu == 'transaksi'): ?>
            <?php if (isset($_GET['edit'])):
                $id_pinjam = (int)$_GET['edit'];
                $trx_edit = $conn->query("
                    SELECT p.id_pinjam, p.id_user, p.id_buku, p.tgl_pinjam, p.tgl_kembali, p.status,
                           u.nama_lengkap as nama_user,
                           b.judul as judul_buku
                    FROM peminjaman p
                    JOIN users u ON p.id_user = u.id
                    JOIN buku b ON p.id_buku = b.id_buku
                    WHERE p.id_pinjam = $id_pinjam
                ")->fetch_assoc();

                if ($trx_edit):
            ?>
                <!-- HANYA TAMPILKAN FORM EDIT -->
                <h3 class="page-title"><i class="fas fa-edit"></i> Edit Transaksi</h3>
                <form method="POST" action="proses.php?action=edit_transaksi" class="max-w-500">
                    <input type="hidden" name="id_pinjam" value="<?= $trx_edit['id_pinjam'] ?>">

                    <!-- Dropdown Anggota -->
                    <div class="custom-dropdown">
                        <input type="hidden" name="id_user" id="edit-user-input" value="<?= $trx_edit['id_user'] ?>" required>
                        <div class="dropdown-header" id="edit-user-header">
                            <span id="edit-user-placeholder"><?= htmlspecialchars($trx_edit['nama_user']) ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <ul class="dropdown-list" id="edit-user-list">
                            <?php
                            $all_users = $conn->query("SELECT id, nama_lengkap FROM users WHERE role = 'user'");
                            while ($u = $all_users->fetch_assoc()):
                            ?>
                            <li data-value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nama_lengkap']) ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                    <!-- Dropdown Buku -->
                    <div class="custom-dropdown">
                        <input type="hidden" name="id_buku" id="edit-buku-input" value="<?= $trx_edit['id_buku'] ?>" required>
                        <div class="dropdown-header" id="edit-buku-header">
                            <span id="edit-buku-placeholder"><?= htmlspecialchars($trx_edit['judul_buku']) ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <ul class="dropdown-list" id="edit-buku-list">
                            <?php
                            $all_buku = $conn->query("SELECT id_buku, judul FROM buku ORDER BY judul");
                            while ($b = $all_buku->fetch_assoc()):
                            ?>
                            <li data-value="<?= $b['id_buku'] ?>"><?= htmlspecialchars($b['judul']) ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                    <input type="date" name="tgl_pinjam" value="<?= $trx_edit['tgl_pinjam'] ?>" required>
                    <input type="date" name="tgl_kembali" value="<?= $trx_edit['tgl_kembali'] ?>">
                    <select name="status" required>
                        <option value="dipinjam" <?= $trx_edit['status'] == 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                        <option value="dikembalikan" <?= $trx_edit['status'] == 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                    </select>

                    <button type="submit"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="?menu=transaksi" class="btn-link">← Batal</a>
                </form>

            <?php else: ?>
                <div style="color: #ef4444; padding: 20px;">Transaksi tidak ditemukan.</div>
                <a href="?menu=transaksi" class="btn-link">← Kembali ke Daftar</a>
            <?php endif; ?>

            <?php else: ?>
                <!-- MODE NORMAL: DAFTAR + TAMBAH -->
                <h3 class="page-title"><i class="fas fa-history"></i> Semua Transaksi Peminjaman</h3>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchTransaksi" placeholder="Cari nama user atau judul buku...">
                </div>
                <table id="tableTransaksi">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Buku</th>
                            <th>Pinjam</th>
                            <th>Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $trx = $conn->query("
                            SELECT p.id_pinjam, u.nama_lengkap, b.judul, p.tgl_pinjam, p.tgl_kembali, p.status
                            FROM peminjaman p
                            JOIN users u ON p.id_user = u.id
                            JOIN buku b ON p.id_buku = b.id_buku
                            ORDER BY p.tgl_pinjam DESC
                        ");
                        while ($t = $trx->fetch_assoc()):
                        ?>
                        <tr data-user="<?= htmlspecialchars(strtolower($t['nama_lengkap'])) ?>" data-buku="<?= htmlspecialchars(strtolower($t['judul'])) ?>">
                            <td><?= htmlspecialchars($t['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($t['judul']) ?></td>
                            <td><?= $t['tgl_pinjam'] ?></td>
                            <td><?= $t['tgl_kembali'] ?: '-' ?></td>
                            <td><span class="status-badge <?= $t['status'] ?>"><?= ucfirst($t['status']) ?></span></td>
                            <td>
                                <a href="?menu=transaksi&edit=<?= $t['id_pinjam'] ?>" class="action" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($t['status'] == 'dipinjam'): ?>
                                    <a href="proses.php?action=selesaikan_paksa&id=<?= $t['id_pinjam'] ?>" 
                                       class="action" 
                                       onclick="return confirm('Selesaikan transaksi ini secara paksa? Stok buku akan dikembalikan.')"
                                       title="Selesaikan Paksa">
                                        <i class="fas fa-check-circle" style="color:#10b981;"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="proses.php?action=hapus_transaksi&id=<?= $t['id_pinjam'] ?>" 
                                   class="action delete" 
                                   onclick="return confirm('Hapus transaksi ini? Ini akan mengganggu stok buku!')"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <!-- FORM TAMBAH TRANSAKSI MANUAL -->
                <h3 class="mt-4 page-title"><i class="fas fa-plus-circle"></i> Tambah Transaksi Manual</h3>
                <form method="POST" action="proses.php?action=tambah_transaksi_manual" class="max-w-500">
                    <div class="custom-dropdown">
                        <input type="hidden" name="id_user" id="selectedUser" required>
                        <div class="dropdown-header" id="userDropdownHeader">
                            <span id="userPlaceholder">-- Pilih Anggota --</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <ul class="dropdown-list" id="userDropdownList">
                            <?php
                            $anggota = $conn->query("SELECT id, nama_lengkap FROM users WHERE role = 'user'");
                            while ($a = $anggota->fetch_assoc()):
                            ?>
                            <li data-value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nama_lengkap']) ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                    <div class="custom-dropdown">
                        <input type="hidden" name="id_buku" id="selectedBuku" required>
                        <div class="dropdown-header" id="bukuDropdownHeader">
                            <span id="bukuPlaceholder">-- Pilih Buku (Stok Tersedia) --</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <ul class="dropdown-list" id="bukuDropdownList">
                            <?php
                            $buku_tersedia = $conn->query("SELECT id_buku, judul, stok FROM buku WHERE stok > 0 ORDER BY judul");
                            while ($b = $buku_tersedia->fetch_assoc()):
                            ?>
                            <li data-value="<?= $b['id_buku'] ?>"><?= htmlspecialchars($b['judul']) ?> (Stok: <?= $b['stok'] ?>)</li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                    <button type="submit"><i class="fas fa-plus"></i> Tambah Transaksi</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
// Filter tabel
['Buku', 'Anggota', 'Transaksi'].forEach(name => {
    const input = document.getElementById('search' + name);
    if (input) {
        input.addEventListener('input', function() {
            const val = this.value.toLowerCase();
            document.querySelectorAll(`#table${name} tbody tr`).forEach(row => {
                let match = false;
                [...row.querySelectorAll('td')].forEach(td => {
                    if (td.textContent.toLowerCase().includes(val)) match = true;
                });
                row.style.display = match ? '' : 'none';
            });
        });
    }
});

// Fungsi setup dropdown yang reusable
function setupDropdown(inputId, headerId, listId, placeholderId) {
    const input = document.getElementById(inputId);
    const header = document.getElementById(headerId);
    const list = document.getElementById(listId);
    const placeholder = document.getElementById(placeholderId);
    const chevron = header.querySelector('i');
    const items = list.querySelectorAll('li');

    let selectedValue = input.value;

    function updateSelection() {
        items.forEach(item => {
            if (item.getAttribute('data-value') === selectedValue) {
                item.style.background = '#4f46e5';
                item.style.color = 'white';
                placeholder.textContent = item.textContent;
            } else {
                item.style.background = '';
                item.style.color = '';
            }
        });
    }

    items.forEach(item => {
        item.addEventListener('mouseenter', function() {
            if (this.getAttribute('data-value') !== selectedValue) {
                this.style.background = '#f0f4ff';
                this.style.color = '#4f46e5';
            }
        });
        item.addEventListener('mouseleave', function() {
            if (this.getAttribute('data-value') !== selectedValue) {
                this.style.background = '';
                this.style.color = '';
            }
        });
        item.addEventListener('click', function() {
            selectedValue = this.getAttribute('data-value');
            input.value = selectedValue;
            placeholder.textContent = this.textContent;
            list.style.display = 'none';
            header.style.borderColor = '#cbd5e1';
            header.style.boxShadow = 'none';
            chevron.style.transform = 'rotate(0deg)';
            chevron.style.color = '#64748b';
        });
    });

    header.addEventListener('click', function(e) {
        e.stopPropagation();
        const isOpen = list.style.display === 'block';
        if (!isOpen) {
            list.style.display = 'block';
            header.style.borderColor = '#4f46e5';
            header.style.boxShadow = '0 0 0 3px rgba(79, 70, 229, 0.2)';
            chevron.style.transform = 'rotate(180deg)';
            chevron.style.color = '#4f46e5';
            updateSelection();
        } else {
            list.style.display = 'none';
            header.style.borderColor = '#cbd5e1';
            header.style.boxShadow = 'none';
            chevron.style.transform = 'rotate(0deg)';
            chevron.style.color = '#64748b';
        }
    });

    // Inisialisasi tampilan awal
    updateSelection();
}

// Inisialisasi semua dropdown saat DOM siap
document.addEventListener('DOMContentLoaded', function() {
    // Untuk form TAMBAH transaksi
    if (document.getElementById('selectedUser')) {
        setupDropdown('selectedUser', 'userDropdownHeader', 'userDropdownList', 'userPlaceholder');
    }
    if (document.getElementById('selectedBuku')) {
        setupDropdown('selectedBuku', 'bukuDropdownHeader', 'bukuDropdownList', 'bukuPlaceholder');
    }

    // Untuk form EDIT transaksi
    if (document.getElementById('edit-user-input')) {
        setupDropdown('edit-user-input', 'edit-user-header', 'edit-user-list', 'edit-user-placeholder');
    }
    if (document.getElementById('edit-buku-input')) {
        setupDropdown('edit-buku-input', 'edit-buku-header', 'edit-buku-list', 'edit-buku-placeholder');
    }

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(e) {
        const dropdowns = [
            { list: 'userDropdownList', header: 'userDropdownHeader' },
            { list: 'bukuDropdownList', header: 'bukuDropdownHeader' },
            { list: 'edit-user-list', header: 'edit-user-header' },
            { list: 'edit-buku-list', header: 'edit-buku-header' }
        ];

        dropdowns.forEach(d => {
            const list = document.getElementById(d.list);
            const header = document.getElementById(d.header);
            if (list && header && !header.contains(e.target) && !list.contains(e.target)) {
                list.style.display = 'none';
                header.style.borderColor = '#cbd5e1';
                header.style.boxShadow = 'none';
                const chev = header.querySelector('i');
                if (chev) {
                    chev.style.transform = 'rotate(0deg)';
                    chev.style.color = '#64748b';
                }
            }
        });
    });

    // Auto-focus ke input pertama di form edit
    if (document.querySelector('form[action*="edit_anggota"]') || document.querySelector('form[action*="edit_transaksi"]')) {
        const firstInput = document.querySelector('form input:not([type="hidden"])');
        if (firstInput) firstInput.focus();
    }
});
</script>

</body>
</html>