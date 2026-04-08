<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "siswa") {
    header("Location: ../auth/login.php");
    exit;
}

/* =====================
   HANDLE FORM SUBMISSION
===================== */
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama    = trim($_POST['nama']);
    $judul   = trim($_POST['judul']);
    $isi     = trim($_POST['isi']);
    $kategori = trim($_POST['kategori']);
    
    // Validasi
    if (empty($nama)) {
        $error = "Nama tidak boleh kosong";
    } elseif (empty($judul)) {
        $error = "Judul aspirasi tidak boleh kosong";
    } elseif (strlen($judul) < 5) {
        $error = "Judul minimal 5 karakter";
    } elseif (empty($isi)) {
        $error = "Deskripsi tidak boleh kosong";
    } elseif (strlen($isi) < 10) {
        $error = "Deskripsi minimal 10 karakter";
    } elseif (empty($kategori)) {
        $error = "Kategori harus dipilih";
    } else {
        // Sanitize input
        $nama = mysqli_real_escape_string($koneksi, $nama);
        $judul = mysqli_real_escape_string($koneksi, $judul);
        $isi = mysqli_real_escape_string($koneksi, $isi);
        $kategori = mysqli_real_escape_string($koneksi, $kategori);
        
        $tanggal = date('Y-m-d H:i:s');
        
        $query = mysqli_query($koneksi, "
            INSERT INTO aspirasi (nama, judul, isi, kategori, tanggal, status)
            VALUES ('$nama', '$judul', '$isi', '$kategori', '$tanggal', 'menunggu')
        ");
        
        if ($query) {
            $success = "Aspirasi berhasil ditambahkan! Terima kasih atas masukan Anda.";
            // Reset form
            $_POST = [];
        } else {
            $error = "Gagal menyimpan aspirasi: " . mysqli_error($koneksi);
        }
    }
}

$nama_siswa = $_SESSION['nama'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aspirasi - SuaraSiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-50 to-orange-50 text-gray-800 pb-24">

<!-- MINIMALIST HEADER -->
<header class="bg-gradient-to-r from-white via-orange-50 to-white shadow-lg border-b border-orange-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="../img/logostm.png" class="h-10">
            <div class="hidden sm:block">
                <span class="text-lg font-bold bg-gradient-to-r from-orange-600 to-orange-500 bg-clip-text text-transparent">STM</span>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">AL MADANI GARUT</p>
            </div>
        </div>
        <a href="../auth/logout.php" class="flex items-center gap-2 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-lg font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="bi bi-box-arrow-right"></i>
            <span class="hidden md:inline">Logout</span>
        </a>
    </div>
</header>

<div class="flex min-h-screen">
    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 w-full max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold">Tambah Aspirasi</h1>
                <p class="text-gray-500 mt-1">Sampaikan aspirasi atau keluhan Anda kepada sekolah</p>
            </div>
            <span class="text-sm text-slate-500">Siswa | SuaraSiswa</span>
        </div>

        <!-- SUCCESS MESSAGE -->
        <?php if ($success): ?>
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                </svg>
                <div>
                    <p class="font-semibold">Sukses!</p>
                    <p><?= $success ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- ERROR MESSAGE -->
        <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                </svg>
                <div>
                    <p class="font-semibold">Kesalahan!</p>
                    <p><?= $error ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- FORM CONTAINER -->
        <div class="max-w-2xl bg-white rounded-xl shadow-sm p-8">
            
            <form method="POST" action="" class="space-y-6">

                <!-- NAMA FIELD -->
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Anda
                    </label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        value="<?= htmlspecialchars($nama_siswa) ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        placeholder="Nama Anda"
                        readonly
                    >
                    <p class="text-xs text-gray-500 mt-1">Nama otomatis terisi dari profil Anda</p>
                </div>

                <!-- JUDUL ASPIRASI -->
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">
                        Judul Aspirasi <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="judul" 
                        name="judul" 
                        value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        placeholder="Contoh: Ruang Kelas Terlalu Panas"
                        maxlength="100"
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">Minimal 5 karakter</p>
                </div>

                <!-- KATEGORI -->
                <div>
                    <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="id_kategori" required>
    <option value="">-- Pilih Kategori --</option>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM kategori");
    while($row = mysqli_fetch_assoc($data)){
        echo "<option value='".$row['id_kategori']."'>".$row['nama_kategori']."</option>";
    }
    ?>
                     
                    </select>
                </div>

                <!-- ISI/DESKRIPSI -->
                <div>
                    <label for="isi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi Detail <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="isi" 
                        name="isi" 
                        rows="6"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none"
                        placeholder="Jelaskan secara detail masalahnya, lokasi, dan saran perbaikan Anda..."
                        maxlength="1000"
                        required
                    ><?= htmlspecialchars($_POST['isi'] ?? '') ?></textarea>
                    <div class="flex justify-between mt-1">
                        <p class="text-xs text-gray-500">Minimal 10 karakter</p>
                        <p class="text-xs text-gray-500" id="charCount">0/1000</p>
                    </div>
                </div>

                <!-- BUTTONS -->
                <div class="flex gap-3 pt-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 rounded-lg transition flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8m0 8l-4-2m4 2l4-2"/>
                        </svg>
                        Kirim Aspirasi
                    </button>
                    <a 
                        href="dashboard.php" 
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition text-center"
                    >
                        Batal
                    </a>
                </div>

            </form>

            <!-- INFO BOX -->
            <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h3 class="font-semibold text-blue-900 mb-2">Catatan Penting:</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>✓ Sampaikan aspirasi dengan jelas dan rinci</li>
                    <li>✓ Sertakan lokasi/area yang bermasalah</li>
                    <li>✓ Berikan saran konstruktif untuk perbaikan</li>
                    <li>✓ Aspirasi Anda akan diproses dalam waktu 3-5 hari kerja</li>
                </ul>
            </div>

        </div>

        <!-- BACK BUTTON -->
        <div class="mt-6">
            <a href="dashboard.php"
               class="inline-flex items-center bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition">
                ← Kembali ke Dashboard
            </a>
        </div>

    </main>
</div>

<!-- SCRIPT -->
<script>
    // Character counter
    const textarea = document.getElementById('isi');
    const charCount = document.getElementById('charCount');
    
    textarea.addEventListener('input', function() {
        charCount.textContent = this.value.length + '/1000';
    });
    
    // Initialize counter
    charCount.textContent = textarea.value.length + '/1000';
</script>

    </main>
</div>

<!-- BOTTOM NAVIGATION -->
<nav class="fixed bottom-0 left-0 right-0 bg-white shadow-2xl border-t border-gray-200 z-40">
    <div class="max-w-7xl mx-auto flex justify-around items-center h-20 px-4">
        <a href="dashboard.php" class="flex flex-col items-center justify-center py-2 px-3 rounded-lg text-gray-600 hover:text-orange-600 font-semibold text-sm transition-all duration-200">
            <i class="bi bi-house-door-fill text-xl mb-1"></i>
            <span>Dashboard</span>
        </a>
        <a href="datasiswa.php" class="flex flex-col items-center justify-center py-2 px-3 rounded-lg text-gray-600 hover:text-orange-600 font-semibold text-sm transition-all duration-200">
            <i class="bi bi-person-badge text-xl mb-1"></i>
            <span>Profil</span>
        </a>
        <a href="sarana.php" class="flex flex-col items-center justify-center py-2 px-3 rounded-lg text-gray-600 hover:text-orange-600 font-semibold text-sm transition-all duration-200">
            <i class="bi bi-building text-xl mb-1"></i>
            <span>Sarana</span>
        </a>
        <a href="chatsiswa.php" class="flex flex-col items-center justify-center py-2 px-3 rounded-lg text-gray-600 hover:text-orange-600 font-semibold text-sm transition-all duration-200">
            <i class="bi bi-chat-dots-fill text-xl mb-1"></i>
            <span>Chat</span>
        </a>
        <a href="histori-aspirasi.php" class="flex flex-col items-center justify-center py-2 px-3 rounded-lg text-gray-600 hover:text-orange-600 font-semibold text-sm transition-all duration-200">
            <i class="bi bi-clock-history text-xl mb-1"></i>
            <span>Histori</span>
        </a>
    </div>
</nav>

</body>
</html>
