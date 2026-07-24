<?php
include 'koneksi.php';
$pesan = '';

if (isset($_POST['register'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; 

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Username sudah terpakai!";
    } else {
        $query = "INSERT INTO users (username, nama_lengkap, password, role, status) VALUES ('$username', '$nama', '$password', '$role', 'aktif')";
        mysqli_query($conn, $query);
        header("Location: login.php?registered=true");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Mahasiswa - UMRI Universitas Muhammadyah Riau Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md border border-slate-200">
        <div class="text-center mb-6">
            <img src="logoPU1.png" alt="Logo Kampus UMRI" class="h-14 mx-auto mb-2 object-contain" onerror="this.src='https://via.placeholder.com/50'"/>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Daftar Akun Mahasiswa</h1>
            <p class="text-slate-500 text-sm">UMRI Universitas Muhammadyah Riau Indonesia</p>
        </div>

        <?php if ($pesan): ?>
            <div class="bg-rose-100 text-rose-700 p-3 rounded-xl mb-4 text-sm font-semibold text-center"><?= $pesan; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Contoh: Ahmad Rezki Hamdallah" required class="w-full border rounded-xl p-3 bg-slate-50 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Username</label>
                <input type="text" name="username" required class="w-full border rounded-xl p-3 bg-slate-50 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded-xl p-3 bg-slate-50 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <button type="submit" name="register" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition shadow-md">
                Daftar Akun Mahasiswa
            </button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-4">Sudah punya akun? <a href="login.php" class="text-indigo-600 font-bold hover:underline">Login di sini</a></p>
    </div>
</body>
</html>