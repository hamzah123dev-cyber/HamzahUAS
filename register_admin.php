<?php
// ==========================================
// REGISTRASI KHUSUS ADMIN KAMPUS (RAHASIA)
// ==========================================
include 'koneksi.php';
$pesan = '';

if (isset($_POST['register_admin'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $kode_rahasia = $_POST['kode_rahasia'];
    
    // [KODE KEAMANAN ADMIN] Hanya orang yang tahu kode ini yang bisa jadi Admin!
    // Kamu bisa mengganti 'ADMINPU2026' dengan kata sandi rahasia pilihanmu
    $KODE_OTORISASI = "ADMINPU2026"; 

    if ($kode_rahasia !== $KODE_OTORISASI) {
        $pesan = "Kode Otorisasi Admin Salah!";
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Username Admin sudah terpakai!";
        } else {
            // Otomatis tersimpan sebagai 'admin'
            $query = "INSERT INTO users (username, nama_lengkap, password, role, status) VALUES ('$username', '$nama', '$password', 'admin', 'aktif')";
            mysqli_query($conn, $query);
            header("Location: login.php?registered=true");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Admin Universitas Potensi Utama</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md border border-slate-700">
        <div class="text-center mb-6">
            <!-- [LOGO KAMPUS] -->
            <img src="logoPU.png" alt="Logo Kampus" class="h-14 mx-auto mb-2 object-contain" onerror="this.src='https://via.placeholder.com/50'"/>
            <h1 class="text-2xl font-bold text-indigo-950">Registrasi Admin Baru</h1>
            <p class="text-slate-500 text-xs">Halaman Khusus Pengelola & Staff Kampus</p>
        </div>

        <?php if ($pesan): ?>
            <div class="bg-rose-100 text-rose-700 p-3 rounded-xl mb-4 text-sm font-semibold text-center"><?= $pesan; ?></div>
        <?php endif; ?>

        <form action="register_admin.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Nama Lengkap Admin</label>
                <input type="text" name="nama_lengkap" placeholder="Contoh: Dr. Farel M.Kom" required class="w-full border rounded-xl p-3 bg-slate-50 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Username Admin</label>
                <input type="text" name="username" required class="w-full border rounded-xl p-3 bg-slate-50 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded-xl p-3 bg-slate-50 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-indigo-700 font-bold mb-1">Kode Otorisasi Kunci Admin</label>
                <input type="password" name="kode_rahasia" placeholder="Masukkan kode rahasia admin" required class="w-full border border-indigo-300 rounded-xl p-3 bg-indigo-50 focus:ring-2 focus:ring-indigo-500 outline-none">
                <p class="text-[11px] text-slate-400 mt-1">*Kode bawaan: <strong>ADMINPU2026</strong></p>
            </div>
            <button type="submit" name="register_admin" class="w-full bg-indigo-950 hover:bg-black text-white font-bold py-3 rounded-xl transition shadow-md">
                Daftar Sebagai Admin
            </button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-4">Kembali ke <a href="login.php" class="text-indigo-600 font-bold hover:underline">Halaman Login</a></p>
    </div>
</body>
</html>