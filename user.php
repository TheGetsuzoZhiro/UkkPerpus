<?php
require_once 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$menu = $_GET['menu'] ?? 'home';

$user_data = $conn->query("SELECT nama_lengkap FROM users WHERE id = " . $_SESSION['user_id'])->fetch_assoc();
$nama_user = $user_data['nama_lengkap'];

// Mapping ikon & judul
$icons = [
    'home' => 'fas fa-chart-line',
    'pinjam' => 'fas fa-book-medical',
    'pengembalian' => 'fas fa-undo',
    'riwayat' => 'fas fa-history'
];

$titles = [
    'home' => 'Dashboard User',
    'pinjam' => 'Pinjam Buku',
    'pengembalian' => 'Pengembalian Buku',
    'riwayat' => 'Riwayat Peminjaman'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User - Perpustakaan Digital</title>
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
        .page-title, .stats-grid, .max-w-500, table, .custom-dropdown {
            animation: titleSlide 0.6s ease-out forwards;
            opacity: 0;
        }
        .page-title { animation-delay: 0s !important; }
        .stats-grid { animation-delay: 0.2s; }
        .max-w-500, table, .custom-dropdown { animation-delay: 0.3s; }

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

        /* BUTTON */
        button[type="submit"] {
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
        }
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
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

        .max-w-500 {
            max-width: 520px;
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
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            text-decoration: none;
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
    <a href="?menu=pinjam" class="<?= $menu == 'pinjam' ? 'active' : '' ?>">
        <i class="fas fa-book-medical"></i> <span>Pinjam Buku</span>
    </a>
    <a href="?menu=pengembalian" class="<?= $menu == 'pengembalian' ? 'active' : '' ?>">
        <i class="fas fa-undo"></i> <span>Pengembalian</span>
    </a>
    <a href="?menu=riwayat" class="<?= $menu == 'riwayat' ? 'active' : '' ?>">
        <i class="fas fa-history"></i> <span>Riwayat</span>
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
            <?= htmlspecialchars($titles[$menu] ?? 'Dashboard User') ?>
        </h1>
        <span>Halo, <?= htmlspecialchars($nama_user) ?></span>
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
            <!-- DASHBOARD -->
            <h2 class="page-title" style="font-size: 1.4rem; margin-top: 12px; animation-delay: 0.1s;">
                Selamat datang di Perpustakaan Digital!
            </h2>
            <p style="color: #64748b; margin-top: 8px; font-size: 1.05rem; animation: titleSlide 0.6s ease-out 0.2s forwards; opacity: 0;">
                Pinjam buku favoritmu dengan mudah dan aman.
            </p>

            <div class="stats-grid">
                <a href="?menu=pinjam" class="dashboard-card">
                    <i class="fas fa-book-open" style="color:#4f46e5;"></i>
                    <h3>Buku Tersedia</h3>
                    <p><?= $conn->query("SELECT COUNT(*) as total FROM buku WHERE stok > 0")->fetch_assoc()['total'] ?> judul</p>
                </a>
                <a href="?menu=pengembalian" class="dashboard-card">
                    <i class="fas fa-exchange-alt" style="color:#ef4444;"></i>
                    <h3>Sedang Dipinjam</h3>
                    <p><?= $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = {$_SESSION['user_id']} AND status = 'dipinjam'")->fetch_assoc()['total'] ?> buku</p>
                </a>
                <a href="?menu=riwayat" class="dashboard-card">
                    <i class="fas fa-check-circle" style="color:#10b981;"></i>
                    <h3>Selesai</h3>
                    <p><?= $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = {$_SESSION['user_id']} AND status = 'dikembalikan'")->fetch_assoc()['total'] ?> kali</p>
                </a>
            </div>

        <?php elseif ($menu == 'pinjam'): ?>
            <!-- FORM PINJAM -->
            <h3 class="page-title" style="font-size: 1.5rem;"><i class="fas fa-book-medical"></i> Pinjam Buku Sekarang</h3>
            <form method="POST" action="proses.php?action=pinjam" class="max-w-500">
                <!-- CUSTOM DROPDOWN -->
                <div class="custom-dropdown" style="position: relative; margin: 16px 0 24px;">
                    <input type="hidden" name="id_buku" id="selectedBuku" required>
                    <div class="dropdown-header" id="dropdownHeader" style="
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
                    ">
                        <span id="placeholder">-- Pilih Buku (Stok Tersedia) --</span>
                        <i class="fas fa-chevron-down" id="chevronIcon" style="color: #64748b; transition: transform 0.25s;"></i>
                    </div>
                    <ul class="dropdown-list" id="dropdownList" style="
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
                    ">
                        <?php
                        $buku = $conn->query("SELECT * FROM buku WHERE stok > 0 ORDER BY judul");
                        while ($b = $buku->fetch_assoc()):
                        ?>
                        <li data-value="<?= $b['id_buku'] ?>" style="padding:14px 16px;cursor:pointer;color:#1e293b;transition:all 0.2s ease;">
                            <?= htmlspecialchars($b['judul']) ?> (Stok: <?= $b['stok'] ?>)
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <button type="submit"><i class="fas fa-bookmark"></i> Pinjam Sekarang</button>
                <a href="?menu=home" class="btn-link">← Kembali ke Dashboard</a>
            </form>

            <script>
                // ... (script dropdown tetap sama) ...
                document.addEventListener('DOMContentLoaded', function() {
                    const header = document.getElementById('dropdownHeader');
                    const list = document.getElementById('dropdownList');
                    const placeholder = document.getElementById('placeholder');
                    const hiddenInput = document.getElementById('selectedBuku');
                    const chevron = document.getElementById('chevronIcon');
                    const items = list.querySelectorAll('li');

                    let selectedValue = null;

                    function updateItemStyles() {
                        items.forEach(item => {
                            const value = item.getAttribute('data-value');
                            if (value === selectedValue) {
                                item.style.background = '#4f46e5';
                                item.style.color = 'white';
                            } else {
                                item.style.background = 'white';
                                item.style.color = '#1e293b';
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
                                this.style.background = 'white';
                                this.style.color = '#1e293b';
                            }
                        });

                        item.addEventListener('click', function() {
                            selectedValue = this.getAttribute('data-value');
                            const text = this.textContent;
                            hiddenInput.value = selectedValue;
                            placeholder.textContent = text;
                            placeholder.style.color = '#1e293b';
                            updateItemStyles();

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
                            updateItemStyles();
                        } else {
                            list.style.display = 'none';
                            header.style.borderColor = '#cbd5e1';
                            header.style.boxShadow = 'none';
                            chevron.style.transform = 'rotate(0deg)';
                            chevron.style.color = '#64748b';
                        }
                    });

                    document.addEventListener('click', function(e) {
                        if (!header.contains(e.target) && !list.contains(e.target)) {
                            list.style.display = 'none';
                            header.style.borderColor = '#cbd5e1';
                            header.style.boxShadow = 'none';
                            chevron.style.transform = 'rotate(0deg)';
                            chevron.style.color = '#64748b';
                        }
                    });

                    updateItemStyles();
                });
            </script>

        <?php elseif ($menu == 'pengembalian'): ?>
            <!-- HALAMAN PENGELOLAAN BUKU YANG BELUM DIKEMBALIKAN -->
            <h3 class="page-title" style="font-size: 1.5rem;"><i class="fas fa-undo"></i> Buku yang Belum Dikembalikan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $pinjamAktif = $conn->query("
                        SELECT p.id_pinjam, b.judul, p.tgl_pinjam, p.tgl_kembali
                        FROM peminjaman p
                        JOIN buku b ON p.id_buku = b.id_buku
                        WHERE p.id_user = {$_SESSION['user_id']} AND p.status = 'dipinjam'
                        ORDER BY p.tgl_pinjam DESC
                    ");
                    if ($pinjamAktif->num_rows == 0):
                    ?>
                    <tr>
                        <td colspan="4" style="text-align:center;color:#64748b;padding:24px;font-size:1.1rem;">
                            Tidak ada buku yang perlu dikembalikan
                        </td>
                    </tr>
                    <?php else:
                        while ($r = $pinjamAktif->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($r['judul']) ?></td>
                        <td><?= $r['tgl_pinjam'] ?></td>
                        <td><?= $r['tgl_kembali'] ?: '-' ?></td>
                        <td>
                            <a href="proses.php?action=kembali&id=<?= $r['id_pinjam'] ?>" 
                               class="action" style="color:#10b981;" 
                               onclick="return confirm('Yakin ingin mengembalikan buku ini?')">
                                <i class="fas fa-undo"></i> Kembalikan
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
            <a href="?menu=home" class="btn-link" style="margin-top: 24px;">← Kembali ke Dashboard</a>

        <?php elseif ($menu == 'riwayat'): ?>
            <!-- RIWAYAT LENGKAP (SEMUA STATUS) -->
            <h3 class="page-title" style="font-size: 1.5rem;"><i class="fas fa-history"></i> Riwayat Peminjaman Lengkap</h3>
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $riwayat = $conn->query("
                        SELECT p.id_pinjam, b.judul, p.tgl_pinjam, p.tgl_kembali, p.status
                        FROM peminjaman p
                        JOIN buku b ON p.id_buku = b.id_buku
                        WHERE p.id_user = {$_SESSION['user_id']}
                        ORDER BY p.tgl_pinjam DESC
                    ");
                    if ($riwayat->num_rows == 0):
                    ?>
                    <tr>
                        <td colspan="4" style="text-align:center;color:#64748b;padding:24px;font-size:1.1rem;">
                            Belum ada riwayat peminjaman
                        </td>
                    </tr>
                    <?php else:
                        while ($r = $riwayat->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($r['judul']) ?></td>
                        <td><?= $r['tgl_pinjam'] ?></td>
                        <td><?= $r['tgl_kembali'] ?: '-' ?></td>
                        <td><span class="status-badge <?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                    </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
            <a href="?menu=home" class="btn-link" style="margin-top: 24px;">← Kembali ke Dashboard</a>

        <?php endif; ?>
    </div>
</div>

</body>
</html>