<?php
include 'koneksi.php';
$pesan = '';

if (isset($_POST['register_dosen'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $kode_rahasia = $_POST['kode_rahasia'];
    
    if ($kode_rahasia !== "DOSENPU2026") {
        $pesan = "Kode Otorisasi Dosen Salah!";
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Username Dosen sudah terpakai!";
        } else {
            mysqli_query($conn, "INSERT INTO users (username, nama_lengkap, password, role, status) VALUES ('$username', '$nama', '$password', 'dosen', 'aktif')");
            header("Location: login.php?registered=true");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Dosen - UMRI Universitas Muhammadyah Riau Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md border border-slate-200">
        <div class="text-center mb-6">
            <img src="logoPU1.png" alt="Logo Kampus UMRI" class="h-14 mx-auto mb-2 object-contain" onerror="this.src='https://via.placeholder.com/50'"/>
            <h1 class="text-2xl font-bold text-emerald-950">Registrasi Dosen Baru</h1>
            <p class="text-slate-500 text-xs">UMRI Universitas Muhammadyah Riau Indonesia</p>
        </div>

        <?php if ($pesan): ?>
            <div class="bg-rose-100 text-rose-700 p-3 rounded-xl mb-4 text-sm font-semibold text-center"><?= $pesan; ?></div>
        <?php endif; ?>

        <form action="register_dosen.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Nama</label>
                <input type="text" name="nama_lengkap" placeholder="Nama & Gelar" required class="w-full border rounded-xl p-3 bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Username Dosen</label>
                <input type="text" name="username" required class="w-full border rounded-xl p-3 bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded-xl p-3 bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-emerald-700 font-bold mb-1">Kode Otorisasi Dosen</label>
                <input type="password" name="kode_rahasia" placeholder="Masukkan kode otorisasi dosen" required class="w-full border border-emerald-300 rounded-xl p-3 bg-emerald-50 outline-none focus:ring-2 focus:ring-emerald-500">
                <p class="text-[11px] text-slate-400 mt-1">*Kode bawaan: <strong>DOSENPU2026</strong></p>
            </div>
            <button type="submit" name="register_dosen" class="w-full bg-emerald-800 hover:bg-emerald-900 text-white font-bold py-3 rounded-xl transition shadow-md">
                Daftar Sebagai Dosen
            </button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-4">Kembali ke <a href="login.php" class="text-emerald-600 font-bold hover:underline">Halaman Login</a></p>
    </div>
</body>
</html>