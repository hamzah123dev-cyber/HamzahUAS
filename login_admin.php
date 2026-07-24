<?php
session_start();
include 'koneksi.php';
$error = '';

if (isset($_POST['login_admin'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    if ($username === 'superadmin123' && $password === '123') {
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = 1;
        $_SESSION['username'] = 'superadmin123';
        $_SESSION['nama_lengkap'] = 'Master Administrator UMRI';
        $_SESSION['role'] = 'admin';

        header("Location: admin.php");
        exit;
    } else {
        $error = "Akses ditolak! Username atau Password Admin salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Khusus Admin - UMRI Universitas Muhammadyah Riau Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="bg-white p-8 rounded-3xl shadow-2xl w-full max-w-md border border-slate-700">
        <div class="text-center mb-6">
            <img src="logoPU1.png" alt="Logo Kampus UMRI" class="h-16 mx-auto mb-3 object-contain" onerror="this.src='https://via.placeholder.com/60'"/>
            <h1 class="text-2xl font-black text-slate-900">Master Admin Control</h1>
            <p class="text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-full w-fit mx-auto mt-2">UMRI Universitas Muhammadyah Riau Indonesia</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-rose-100 text-rose-700 p-3 rounded-xl mb-4 text-xs font-bold text-center border border-rose-200"><?= $error; ?></div>
        <?php endif; ?>

        <form action="login_admin.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1">Username Admin</label>
                <input type="text" name="username" placeholder="Masukkan Username Admin" required class="w-full border border-slate-200 rounded-xl p-3.5 bg-slate-50 text-sm focus:ring-2 focus:ring-slate-700 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1">Password Admin</label>
                <input type="password" name="password" placeholder="Masukkan Password Admin" required class="w-full border border-slate-200 rounded-xl p-3.5 bg-slate-50 text-sm focus:ring-2 focus:ring-slate-700 outline-none">
            </div>
            <button type="submit" name="login_admin" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-3.5 rounded-xl transition text-sm shadow-lg">
                Masuk System Control
            </button>
        </form>
    </div>
</body>
</html>