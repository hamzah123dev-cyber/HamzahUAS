<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}
include 'koneksi.php';

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'overview';

// ==========================================
// 1. KELOLA CIVITAS (DOSEN & MAHASISWA)
// ==========================================
if (isset($_POST['tambah_user'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $kode_id = mysqli_real_escape_string($conn, $_POST['kode_id']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (username, nama_lengkap, kode_id, password, role, status) VALUES ('$username', '$nama', '$kode_id', '$pass', '$role', 'aktif')");
    header("Location: admin.php?tab=users");
    exit;
}

if (isset($_GET['banned'])) {
    $id = (int)$_GET['banned'];
    mysqli_query($conn, "UPDATE users SET status='banned' WHERE id=$id AND role!='admin'");
    header("Location: admin.php?tab=users");
    exit;
}

if (isset($_GET['pulihkan'])) {
    $id = (int)$_GET['pulihkan'];
    mysqli_query($conn, "UPDATE users SET status='aktif' WHERE id=$id AND role!='admin'");
    header("Location: admin.php?tab=users");
    exit;
}

if (isset($_GET['hapus_user'])) {
    $id = (int)$_GET['hapus_user'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role!='admin'");
    header("Location: admin.php?tab=users");
    exit;
}

// ==========================================
// 2. KELOLA AGENDA & KEGIATAN (CRUD)
// ==========================================
$edit_kegiatan_data = null;
if (isset($_GET['edit_kegiatan'])) {
    $id_edit = (int)$_GET['edit_kegiatan'];
    $q_edit = mysqli_query($conn, "SELECT * FROM kegiatan WHERE id = $id_edit");
    if (mysqli_num_rows($q_edit) > 0) {
        $edit_kegiatan_data = mysqli_fetch_assoc($q_edit);
    }
}

if (isset($_POST['tambah_kegiatan'])) {
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $media_name = '';

    if (isset($_FILES['media']) && $_FILES['media']['error'] === 0) {
        // Otomatis buat folder uploads jika belum ada
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $cleanName = preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['media']['name']);
        $media_name = time() . '_' . $cleanName;
        move_uploaded_file($_FILES['media']['tmp_name'], "uploads/" . $media_name);
    }

    mysqli_query($conn, "INSERT INTO kegiatan (jenis, judul, tanggal, deskripsi, media) VALUES ('$jenis', '$judul', '$tanggal', '$deskripsi', '$media_name')");
    header("Location: admin.php?tab=kegiatan");
    exit;
}

if (isset($_POST['update_kegiatan'])) {
    $id_k = (int)$_POST['id_kegiatan'];
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    if (isset($_FILES['media']) && $_FILES['media']['error'] === 0) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $cleanName = preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['media']['name']);
        $media_name = time() . '_' . $cleanName;
        move_uploaded_file($_FILES['media']['tmp_name'], "uploads/" . $media_name);
        mysqli_query($conn, "UPDATE kegiatan SET jenis='$jenis', judul='$judul', tanggal='$tanggal', deskripsi='$deskripsi', media='$media_name' WHERE id=$id_k");
    } else {
        mysqli_query($conn, "UPDATE kegiatan SET jenis='$jenis', judul='$judul', tanggal='$tanggal', deskripsi='$deskripsi' WHERE id=$id_k");
    }
    header("Location: admin.php?tab=kegiatan");
    exit;
}

if (isset($_GET['hapus_kegiatan'])) {
    $id = (int)$_GET['hapus_kegiatan'];
    
    // Hapus file fisik jika ada
    $getMedia = mysqli_query($conn, "SELECT media FROM kegiatan WHERE id = $id");
    if ($rowMedia = mysqli_fetch_assoc($getMedia)) {
        if (!empty($rowMedia['media']) && file_exists("uploads/" . $rowMedia['media'])) {
            unlink("uploads/" . $rowMedia['media']);
        }
    }
    
    mysqli_query($conn, "DELETE FROM kegiatan WHERE id=$id");
    header("Location: admin.php?tab=kegiatan");
    exit;
}

// STATISTIK
$total_mhs = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='user'"));
$total_dosen = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='dosen'"));
$total_kegiatan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM kegiatan"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Panel Admin - UMRI Universitas Muhammadyah Riau Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-yellow-50 text-slate-800 font-sans min-h-screen flex flex-col">

    <!-- NAVBAR TOP -->
    <nav class="bg-yellow-400 text-slate-900 px-8 py-4 flex justify-between items-center shadow-md sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <img src="logoPU1.png" alt="Logo Kampus UMRI" class="h-10 w-auto object-contain" onerror="this.src='https://via.placeholder.com/40'"/>
            <div class="border-l border-yellow-600 pl-3">
                <span class="font-bold text-lg text-slate-900 block leading-tight">UMRI Universitas Muhammadyah Riau Indonesia</span>
                <span class="text-xs text-slate-800 font-medium">Master Panel Admin Akademik</span>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-xs bg-white px-3 py-1.5 rounded-xl border border-yellow-200 text-slate-800 font-semibold shadow-sm">
                Admin Active: <strong class="text-yellow-700"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>
            </span>
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition shadow">Logout</a>
        </div>
    </nav>

    <!-- CONTENT WRAPPER -->
    <div class="flex flex-1 max-w-7xl w-full mx-auto p-6 gap-6">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-white rounded-2xl p-4 shadow-sm border border-yellow-200 h-fit space-y-2">
            <p class="text-xs font-bold text-yellow-700 uppercase tracking-wider px-3 mb-2">Navigasi Utama</p>
            <a href="admin.php?tab=overview" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition <?= $tab === 'overview' ? 'bg-yellow-400 text-slate-900 shadow' : 'text-slate-700 hover:bg-yellow-100'; ?>">
                📊 Ringkasan Sistem
            </a>
            <a href="admin.php?tab=users" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition <?= $tab === 'users' ? 'bg-yellow-400 text-slate-900 shadow' : 'text-slate-700 hover:bg-yellow-100'; ?>">
                👥 Kelola Civitas
            </a>
            <a href="admin.php?tab=kegiatan" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition <?= $tab === 'kegiatan' ? 'bg-yellow-400 text-slate-900 shadow' : 'text-slate-700 hover:bg-yellow-100'; ?>">
                🚀 Agenda & Informasi
            </a>
        </aside>

        <!-- MAIN PANEL -->
        <main class="flex-1 space-y-6">

            <!-- TAB 1: OVERVIEW -->
            <?php if ($tab === 'overview'): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-yellow-200 shadow-sm">
                        <p class="text-xs font-bold text-yellow-700 uppercase">Total Mahasiswa</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-2"><?= $total_mhs; ?></h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-yellow-200 shadow-sm">
                        <p class="text-xs font-bold text-yellow-700 uppercase">Total Dosen Pengajar</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-2"><?= $total_dosen; ?></h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-yellow-200 shadow-sm">
                        <p class="text-xs font-bold text-yellow-700 uppercase">Agenda Terpublikasi</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-2"><?= $total_kegiatan; ?></h3>
                    </div>
                </div>
            <?php endif; ?>

            <!-- TAB 2: CIVITAS AKADEMIKA -->
            <?php if ($tab === 'users'): ?>
                <div class="bg-white p-6 rounded-2xl border border-yellow-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">➕ Tambah Civitas Baru (Dosen / Mahasiswa)</h3>
                    <form action="admin.php?tab=users" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap & Gelar" required class="border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400">
                        <input type="text" name="username" placeholder="Username Login" required class="border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400">
                        <input type="text" name="kode_id" placeholder="NIM (Mahasiswa) / NIPD (Dosen)" required class="border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400">
                        <select name="role" class="border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="user">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                        </select>
                        <input type="password" name="password" placeholder="Password Akun" required class="border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400 md:col-span-2">
                        <button type="submit" name="tambah_user" class="md:col-span-2 bg-yellow-400 hover:bg-yellow-500 text-slate-900 font-bold p-3 rounded-xl transition text-sm shadow">Simpan Data Civitas</button>
                    </form>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-yellow-200 shadow-sm overflow-x-auto">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">👥 Daftar Civitas UMRI</h3>
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="border-b bg-yellow-100/60 text-slate-800">
                                <th class="p-3">Peran</th>
                                <th class="p-3">Nama</th>
                                <th class="p-3">NIM / NIPD</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $u_res = mysqli_query($conn, "SELECT * FROM users WHERE role IN ('user', 'dosen') ORDER BY role DESC, id DESC");
                            while ($u = mysqli_fetch_assoc($u_res)):
                            ?>
                            <tr class="border-b hover:bg-yellow-50/50">
                                <td class="p-3"><span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $u['role'] === 'dosen' ? 'bg-amber-200 text-amber-900' : 'bg-yellow-200 text-yellow-900'; ?>"><?= ucfirst($u['role']); ?></span></td>
                                <td class="p-3 font-semibold"><?= htmlspecialchars($u['nama_lengkap']); ?></td>
                                <td class="p-3 font-mono text-slate-600"><?= htmlspecialchars($u['kode_id']); ?></td>
                                <td class="p-3"><span class="px-2 py-1 text-xs font-bold rounded-full <?= $u['status'] === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>"><?= ucfirst($u['status']); ?></span></td>
                                <td class="p-3 text-center space-x-1">
                                    <?php if ($u['status'] === 'aktif'): ?>
                                        <a href="admin.php?tab=users&banned=<?= $u['id']; ?>" onclick="return confirm('Tangguhkan akun ini?')" class="bg-amber-100 text-amber-800 font-bold px-3 py-1 rounded-lg text-xs hover:bg-amber-200">Banned</a>
                                    <?php else: ?>
                                        <a href="admin.php?tab=users&pulihkan=<?= $u['id']; ?>" class="bg-green-100 text-green-800 font-bold px-3 py-1 rounded-lg text-xs hover:bg-green-200">Pulihkan</a>
                                    <?php endif; ?>
                                    <a href="admin.php?tab=users&hapus_user=<?= $u['id']; ?>" onclick="return confirm('Hapus permanen akun ini?')" class="bg-red-100 text-red-700 font-bold px-3 py-1 rounded-lg text-xs hover:bg-red-200">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <!-- TAB 3: AGENDA & KEGIATAN -->
            <?php if ($tab === 'kegiatan'): ?>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- FORM INPUT / EDIT -->
                    <div class="bg-white p-6 rounded-2xl border border-yellow-200 shadow-sm space-y-4 h-fit">
                        <h3 class="text-lg font-bold text-slate-900">
                            <?= $edit_kegiatan_data ? '✏️ Edit Agenda Kegiatan' : '🚀 Terbitkan Agenda UMRI'; ?>
                        </h3>
                        <form action="admin.php?tab=kegiatan" method="POST" enctype="multipart/form-data" class="space-y-4">
                            <?php if ($edit_kegiatan_data): ?>
                                <input type="hidden" name="id_kegiatan" value="<?= $edit_kegiatan_data['id']; ?>">
                            <?php endif; ?>

                            <div>
                                <label class="block text-xs font-bold text-yellow-800 uppercase mb-1">Kategori Kegiatan</label>
                                <select name="jenis" class="w-full border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400">
                                    <?php 
                                    $opsi = ['Workshop', 'Pelatihan', 'Lomba', 'Seminar'];
                                    $j_edit = $edit_kegiatan_data ? $edit_kegiatan_data['jenis'] : '';
                                    foreach ($opsi as $o) {
                                        $selected = ($j_edit === $o) ? 'selected' : '';
                                        echo "<option value='$o' $selected>$o</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-yellow-800 uppercase mb-1">Judul Agenda</label>
                                <input type="text" name="judul" value="<?= $edit_kegiatan_data ? htmlspecialchars($edit_kegiatan_data['judul']) : ''; ?>" placeholder="Masukkan judul agenda..." required class="w-full border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-yellow-800 uppercase mb-1">Tanggal Pelaksanaan</label>
                                <input type="text" name="tanggal" value="<?= $edit_kegiatan_data ? htmlspecialchars($edit_kegiatan_data['tanggal']) : ''; ?>" placeholder="Contoh: 25 Agustus 2026" required class="w-full border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-yellow-800 uppercase mb-1">Upload Media <?= $edit_kegiatan_data ? '(Kosongkan jika tidak diubah)' : ''; ?></label>
                                <input type="file" name="media" accept="image/*,video/*" <?= $edit_kegiatan_data ? '' : 'required'; ?> class="w-full border border-yellow-200 rounded-xl p-2 text-xs bg-yellow-50/50">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-yellow-800 uppercase mb-1">Deskripsi Lengkap</label>
                                <textarea name="deskripsi" rows="3" placeholder="Deskripsi agenda..." required class="w-full border border-yellow-200 rounded-xl p-3 text-sm bg-yellow-50/50 outline-none focus:ring-2 focus:ring-yellow-400"><?= $edit_kegiatan_data ? htmlspecialchars($edit_kegiatan_data['deskripsi']) : ''; ?></textarea>
                            </div>

                            <?php if ($edit_kegiatan_data): ?>
                                <div class="flex gap-2">
                                    <button type="submit" name="update_kegiatan" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-bold p-3 rounded-xl text-sm transition shadow">Simpan Perubahan</button>
                                    <a href="admin.php?tab=kegiatan" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold p-3 rounded-xl text-sm transition">Batal</a>
                                </div>
                            <?php else: ?>
                                <button type="submit" name="tambah_kegiatan" class="w-full bg-yellow-400 hover:bg-yellow-500 text-slate-900 font-bold p-3 rounded-xl transition text-sm shadow">Publikasikan Informasi</button>
                            <?php endif; ?>
                        </form>
                    </div>

                    <!-- TABEL DAFTAR KEGIATAN -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-yellow-200 shadow-sm overflow-x-auto">
                        <h3 class="text-lg font-bold text-slate-900 mb-4">📋 Daftar Agenda Terpublikasi</h3>
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="border-b bg-yellow-100/60 text-slate-800">
                                    <th class="p-3">Media</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Judul</th>
                                    <th class="p-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $k_res = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id DESC");
                                if (mysqli_num_rows($k_res) === 0):
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-slate-400">Belum ada agenda kegiatan.</td>
                                    </tr>
                                <?php
                                else:
                                    while ($k = mysqli_fetch_assoc($k_res)):
                                        $ext = pathinfo($k['media'], PATHINFO_EXTENSION);
                                        $filePath = "uploads/" . $k['media'];
                                ?>
                                <tr class="border-b hover:bg-yellow-50/50">
                                    <td class="p-3">
                                        <?php if (!empty($k['media']) && file_exists($filePath)): ?>
                                            <?php if (in_array(strtolower($ext), ['mp4', 'webm'])): ?>
                                                <video src="<?= $filePath; ?>" class="h-10 w-14 object-cover rounded-lg" muted></video>
                                            <?php else: ?>
                                                <img src="<?= $filePath; ?>" class="h-10 w-14 object-cover rounded-lg"/>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-slate-400 text-xs">No Media</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3">
                                        <span class="bg-yellow-200 text-yellow-900 font-bold px-2.5 py-1 rounded-full text-xs">
                                            <?= $k['jenis']; ?>
                                        </span>
                                    </td>
                                    <td class="p-3 font-semibold text-slate-800"><?= htmlspecialchars($k['judul']); ?></td>
                                    <td class="p-3 text-center space-x-1">
                                        <a href="admin.php?tab=kegiatan&edit_kegiatan=<?= $k['id']; ?>" class="bg-yellow-100 text-yellow-900 font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-yellow-200">Edit</a>
                                        <a href="admin.php?tab=kegiatan&hapus_kegiatan=<?= $k['id']; ?>" onclick="return confirm('Hapus kegiatan ini?')" class="bg-red-100 text-red-700 font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-red-200">Hapus</a>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile; 
                                endif; 
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            <?php endif; ?>

        </main>
    </div>

</body>
</html>