<?php
require_once 'config.php';

// 'action' BUKAN kolom database → biarkan
$action = $_GET['action'] ?? '';

if ($action == 'login') {
    // 'username' dan 'password' ADA di tabel users → komentari
    $user = $_POST[/*'username'*/];
    $pass = md5($_POST[/*'password'*/]);
    $stmt = $conn->prepare("SELECT id, role FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        // 'id' dan 'role' adalah kolom → tapi ini hasil SELECT, bukan input → biarkan
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        header("Location: " . ($row['role'] == 'admin' ? 'admin.php' : 'user.php'));
    } else {
        header("Location: index.php?error=1");
    }
    exit;
}

// Simpan atau Update Buku
if ($action == 'simpan_buku') {
    // 'id_buku' adalah kolom → komentari
    $id = $_POST[/*'id_buku'*/] ?? null;
    if ($id) {
        $stmt = $conn->prepare("UPDATE buku SET judul=?, penulis=?, penerbit=?, tahun_terbit=?, stok=? WHERE id_buku=?");
        // Semua key ini adalah kolom di tabel buku → komentari
        $stmt->bind_param("sssiii", $_POST[/*'judul'*/], $_POST[/*'penulis'*/], $_POST[/*'penerbit'*/], $_POST[/*'tahun_terbit'*/], $_POST[/*'stok'*/], $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $_POST[/*'judul'*/], $_POST[/*'penulis'*/], $_POST[/*'penerbit'*/], $_POST[/*'tahun_terbit'*/], $_POST[/*'stok'*/]);
    }
    $stmt->execute();
    header("Location: admin.php?menu=buku");
    exit;
}

// Hapus Buku
if ($action == 'hapus_buku') {
    // 'id' di sini mewakili 'id_buku' → kolom → komentari
    $conn->query("DELETE FROM buku WHERE id_buku = " . (int)$_GET[/*'id'*/]);
    header("Location: admin.php?menu=buku");
    exit;
}

// Pinjam Buku
if ($action == 'pinjam') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }

    // 'id_buku' → kolom → komentari
    $id_buku = (int)$_POST[/*'id_buku'*/];
    
    $buku_data = $conn->query("SELECT judul, stok FROM buku WHERE id_buku = $id_buku")->fetch_assoc();
    
    if (!$buku_data || $buku_data['stok'] <= 0) {
        $_SESSION['error'] = "Buku tidak tersedia atau stok habis.";
        header("Location: user.php?menu=pinjam");
        exit;
    }

    $judul = $conn->real_escape_string($buku_data['judul']);
    $user_id = (int)$_SESSION['user_id']; // ini dari session, bukan POST/GET → biarkan
    
    $cek_duplikat = $conn->query("
        SELECT p.id_pinjam
        FROM peminjaman p
        JOIN buku b ON p.id_buku = b.id_buku
        WHERE p.id_user = $user_id
          AND b.judul = '$judul'
          AND p.status = 'dipinjam'
    ");

    if ($cek_duplikat->num_rows > 0) {
        $_SESSION['error'] = "Anda sudah meminjam buku \"" . htmlspecialchars($buku_data['judul']) . "\" dan belum mengembalikannya.";
        header("Location: user.php?menu=pinjam");
        exit;
    }

    $conn->query("INSERT INTO peminjaman (id_user, id_buku, tgl_pinjam, status) VALUES ($user_id, $id_buku, CURDATE(), 'dipinjam')");
    $conn->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku");

    header("Location: user.php?menu=riwayat");
    exit;
}

// Kembalikan Buku
if ($action == 'kembali') {
    // 'id' mewakili 'id_pinjam' → kolom → komentari
    $id_pinjam = (int)$_GET[/*'id'*/];
    $pinjam = $conn->query("SELECT id_buku FROM peminjaman WHERE id_pinjam = $id_pinjam")->fetch_assoc();
    if ($pinjam) {
        $conn->query("UPDATE peminjaman SET tgl_kembali = CURDATE(), status = 'dikembalikan' WHERE id_pinjam = $id_pinjam");
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$pinjam['id_buku']}");
    }
    header("Location: user.php?menu=riwayat");
    exit;
}

// Tambah Anggota
if ($action == 'tambah_anggota') {
    // 'username', 'nama_lengkap', 'password' → kolom users → komentari
    $pass = md5($_POST[/*'password'*/]);
    $stmt = $conn->prepare("INSERT INTO users (username, nama_lengkap, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $_POST[/*'username'*/], $_POST[/*'nama_lengkap'*/], $pass);
    $stmt->execute();
    header("Location: admin.php?menu=anggota");
    exit;
}

// Hapus Anggota
if ($action == 'hapus_anggota') {
    // 'id' → kolom → komentari
    $conn->query("DELETE FROM users WHERE id = " . (int)$_GET[/*'id'*/]);
    header("Location: admin.php?menu=anggota");
    exit;
}

// Selesaikan Paksa
if ($action == 'selesaikan_paksa') {
    $id_pinjam = (int)$_GET[/*'id'*/]; // 'id' = id_pinjam → kolom
    $pinjam = $conn->query("SELECT id_buku FROM peminjaman WHERE id_pinjam = $id_pinjam")->fetch_assoc();
    if ($pinjam) {
        $conn->query("UPDATE peminjaman SET tgl_kembali = CURDATE(), status = 'dikembalikan' WHERE id_pinjam = $id_pinjam");
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$pinjam['id_buku']}");
    }
    header("Location: admin.php?menu=transaksi");
    exit;
}

// Hapus Transaksi
if ($action == 'hapus_transaksi') {
    $id_pinjam = (int)$_GET[/*'id'*/];
    $pinjam = $conn->query("SELECT id_buku, status FROM peminjaman WHERE id_pinjam = $id_pinjam")->fetch_assoc();
    if ($pinjam && $pinjam['status'] == 'dipinjam') {
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$pinjam['id_buku']}");
    }
    $conn->query("DELETE FROM peminjaman WHERE id_pinjam = $id_pinjam");
    header("Location: admin.php?menu=transaksi");
    exit;
}

// Tambah Transaksi Manual
if ($action == 'tambah_transaksi_manual') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location: index.php");
        exit;
    }

    // 'id_user' dan 'id_buku' → kolom → komentari
    $id_user = (int)$_POST[/*'id_user'*/];
    $id_buku = (int)$_POST[/*'id_buku'*/];

    $buku_data = $conn->query("SELECT judul, stok FROM buku WHERE id_buku = $id_buku")->fetch_assoc();
    
    if (!$buku_data || $buku_data['stok'] <= 0) {
        $_SESSION['error'] = "Buku tidak tersedia atau stok habis.";
        header("Location: admin.php?menu=transaksi");
        exit;
    }

    $judul = $conn->real_escape_string($buku_data['judul']);
    $cek_duplikat = $conn->query("
        SELECT p.id_pinjam
        FROM peminjaman p
        JOIN buku b ON p.id_buku = b.id_buku
        WHERE p.id_user = $id_user
          AND b.judul = '$judul'
          AND p.status = 'dipinjam'
    ");

    if ($cek_duplikat->num_rows > 0) {
        $user_nama = $conn->query("SELECT nama_lengkap FROM users WHERE id = $id_user")->fetch_assoc()['nama_lengkap'];
        $_SESSION['error'] = "User \"" . htmlspecialchars($user_nama) . "\" sudah meminjam buku \"" . htmlspecialchars($buku_data['judul']) . "\" dan belum mengembalikannya.";
        header("Location: admin.php?menu=transaksi");
        exit;
    }

    $conn->query("INSERT INTO peminjaman (id_user, id_buku, tgl_pinjam, status) VALUES ($id_user, $id_buku, CURDATE(), 'dipinjam')");
    $conn->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku");

    header("Location: admin.php?menu=transaksi");
    exit;
}

// Edit Transaksi
if ($action == 'edit_transaksi') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location: index.php");
        exit;
    }

    // Semua ini adalah kolom → komentari
    $id_pinjam = (int)$_POST[/*'id_pinjam'*/];
    $id_user_baru = (int)$_POST[/*'id_user'*/];
    $id_buku_baru = (int)$_POST[/*'id_buku'*/];
    $tgl_pinjam = $_POST[/*'tgl_pinjam'*/];
    $tgl_kembali = !empty($_POST[/*'tgl_kembali'*/]) ? $_POST[/*'tgl_kembali'*/] : 'NULL';
    $status_baru = $_POST[/*'status'*/];

    $trx_lama = $conn->query("SELECT id_user, id_buku, status FROM peminjaman WHERE id_pinjam = $id_pinjam")->fetch_assoc();
    
    if ($trx_lama['status'] == 'dipinjam' && $status_baru == 'dikembalikan') {
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$trx_lama['id_buku']}");
    }
    elseif ($trx_lama['status'] == 'dikembalikan' && $status_baru == 'dipinjam') {
        $conn->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku_baru");
    }
    elseif ($trx_lama['status'] == 'dipinjam' && $status_baru == 'dipinjam' && $trx_lama['id_buku'] != $id_buku_baru) {
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$trx_lama['id_buku']}");
        $conn->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku_baru");
    }

    $tgl_kembali_sql = $tgl_kembali == 'NULL' ? 'NULL' : "'$tgl_kembali'";
    $conn->query("
        UPDATE peminjaman 
        SET id_user = $id_user_baru, 
            id_buku = $id_buku_baru, 
            tgl_pinjam = '$tgl_pinjam', 
            tgl_kembali = $tgl_kembali_sql, 
            status = '$status_baru'
        WHERE id_pinjam = $id_pinjam
    ");

    header("Location: admin.php?menu=transaksi");
    exit;
}

// Edit Anggota
if ($action == 'edit_anggota') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location: index.php");
        exit;
    }
    $id = (int)$_POST[/*'id'*/]; // kolom
    $username = $_POST[/*'username'*/]; // kolom

    $cek = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $cek->bind_param("si", $username, $id);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Username sudah digunakan.";
        header("Location: admin.php?menu=anggota&edit=$id");
        exit;
    }

    if (!empty($_POST[/*'password'*/])) { // kolom
        $password = md5($_POST[/*'password'*/]);
        $stmt = $conn->prepare("UPDATE users SET username = ?, nama_lengkap = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssi", $username, $_POST[/*'nama_lengkap'*/], $password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username = ?, nama_lengkap = ? WHERE id = ?");
        $stmt->bind_param("ssi", $username, $_POST[/*'nama_lengkap'*/], $id);
    }
    $stmt->execute();
    header("Location: admin.php?menu=anggota");
    exit;
}
?>