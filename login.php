<?php
session_start();
include 'koneksi.php';
$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username' AND role IN ('user', 'dosen')";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($row['status'] === 'banned') {
            $error = "Akun Anda ditangguhkan oleh Admin!";
        } else if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] === 'dosen') {
                header("Location: dosen.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Akademik - UMRI Universitas Muhammadyah Riau Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-emerald-950 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="bg-white p-8 rounded-3xl shadow-2xl w-full max-w-md border border-emerald-100">
        <div class="text-center mb-6">
            <img src="logoPU1.png" alt="Logo Kampus UMRI" class="h-16 mx-auto mb-3 object-contain" onerror="this.src='https://via.placeholder.com/60'"/>
            <h1 class="text-2xl font-black text-emerald-950">Portal Akademik</h1>
            <p class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full w-fit mx-auto mt-2">UMRI Universitas Muhammadyah Riau Indonesia</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-rose-100 text-rose-700 p-3 rounded-xl mb-4 text-xs font-bold text-center border border-rose-200"><?= $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider mb-1">Username</label>
                <input type="text" name="username" placeholder="Masukkan Username Anda" required class="w-full border border-slate-200 rounded-xl p-3.5 bg-slate-50 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider mb-1">Password</label>
                <input type="password" name="password" placeholder="Masukkan Password" required class="w-full border border-slate-200 rounded-xl p-3.5 bg-slate-50 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <button type="submit" name="login" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3.5 rounded-xl transition text-sm shadow-lg shadow-emerald-700/20">
                Masuk Portal UMRI
            </button>
        </form>
    </div>
</body>
</html>