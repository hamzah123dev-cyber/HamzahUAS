<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id_user");
$user_data = mysqli_fetch_assoc($user_query);

if ($user_data['status'] === 'banned') {
    header("Location: logout.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Mahasiswa - UMRI Universitas Muhammadyah Riau Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen">

    <nav class="bg-emerald-900 text-white shadow-md sticky top-0 z-50 px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <img src="logoPU1.png" alt="Logo Kampus UMRI" class="h-10 w-auto object-contain" onerror="this.src='https://via.placeholder.com/40'"/>
            <div class="border-l-2 border-emerald-500 pl-3">
                <h2 class="font-extrabold text-white leading-tight"><?= htmlspecialchars($user_data['nama_lengkap']); ?> (Mahasiswa UMRI)</h2>
                <p class="text-xs font-semibold text-emerald-200">NIM: <?= htmlspecialchars($user_data['kode_id']); ?></p>
            </div>
        </div>
        <a href="logout.php" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">Logout</a>
    </nav>

    <header class="bg-emerald-950 text-white py-14 px-6 text-center">
        <h1 class="text-3xl md:text-4xl font-black mb-2">Portal Informasi Mahasiswa UMRI</h1>
        <p class="text-emerald-200 text-sm max-w-xl mx-auto">Pengumuman & Agenda Akademik UMRI Universitas Muhammadyah Riau Indonesia</p>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12">
        <h2 class="text-2xl font-bold mb-8 text-slate-800">📌 Pengumuman & Agenda Terbaru</h2>
        <div id="container-kegiatan" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"></div>
    </main>

    <script>
        function muatKegiatan() {
            fetch('ambil_data.php')
                .then(r => r.json())
                .then(data => {
                    const container = document.getElementById('container-kegiatan');
                    container.innerHTML = '';
                    if(data.length === 0) {
                        container.innerHTML = `<p class="text-slate-400 col-span-full text-center py-8">Belum ada kegiatan saat ini.</p>`;
                        return;
                    }
                    data.forEach((item) => {
                        let media = item.media ? 
                            (['mp4','webm'].includes(item.media.split('.').pop().toLowerCase()) ? 
                                `<video autoPlay loop muted class="w-full h-full object-cover" src="uploads/${item.media}"></video>` : 
                                `<img src="uploads/${item.media}" class="w-full h-full object-cover"/>`) : 
                            `<div class="w-full h-full bg-slate-200 flex items-center justify-center text-xs text-slate-400">Tanpa Media</div>`;

                        container.innerHTML += `
                            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                                <div class="h-48 bg-slate-200 relative">${media}<span class="absolute top-4 left-4 bg-emerald-700 text-white text-xs font-bold px-3 py-1 rounded-full">${item.jenis}</span></div>
                                <div class="p-6">
                                    <p class="text-xs font-semibold text-emerald-600 mb-1">${item.tanggal}</p>
                                    <h3 class="font-bold text-lg text-slate-800 mb-2">${item.judul}</h3>
                                    <p class="text-slate-500 text-sm line-clamp-2">${item.deskripsi}</p>
                                </div>
                            </div>`;
                    });
                });
        }
        muatKegiatan();
        setInterval(muatKegiatan, 3000);
    </script>
</body>
</html>