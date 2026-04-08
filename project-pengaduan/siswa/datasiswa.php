<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "siswa") {
    header("Location: ../auth/login.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE role='siswa' ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SuaraSiswa</title>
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
    <main class="flex-1 p-8 w-full">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Rekan Siswa</h1>
                <p class="text-sm text-gray-500">Daftar seluruh siswa yang terdaftar di sistem SuaraSiswa.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow border p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">List Personel Siswa</h2>
                <span class="text-xs font-bold px-3 py-1 bg-slate-100 rounded-full text-slate-500 uppercase tracking-tighter">
                    Total: <?= mysqli_num_rows($query) ?> Siswa
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr class="border-b">
                            <th class="py-3 px-4 text-left">No</th>
                            <th class="text-left py-3 px-4">Nama Lengkap</th>
                            <th class="text-left py-3 px-4">Username</th>
                            <th class="text-left py-3 px-4">Email</th>
                            <th class="text-center py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr class="border-b hover:bg-orange-50 transition">
                                <td class="py-4 px-4 font-mono text-gray-400"><?= $no++ ?></td>
                                <td class="py-4 px-4 font-bold text-gray-700">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs">
                                        @<?= htmlspecialchars($row['username']) ?>
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-gray-500 italic">
                                    <?= htmlspecialchars($row['email']) ?>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-green-100 text-green-700">
                                        Aktif
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="py-10 text-center text-gray-400 italic">
                                    Data siswa belum tersedia dalam database.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">
            <a href="dashboard.php"
               class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-orange-500 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

    </main>
</div>

<!-- BOTTOM NAVIGATION -->
<nav class="fixed bottom-0 left-0 right-0 bg-white shadow-2xl border-t border-gray-200 z-40">
    <div class="max-w-7xl mx-auto flex justify-around items-center h-20 px-4">
        <a href="dashboard.php" class="flex flex-col items-center justify-center py-2 px-3 rounded-lg text-gray-600 hover:text-orange-600 font-semibold text-sm transition-all duration-200">
            <i class="bi bi-house-door-fill text-xl mb-1"></i>
            <span>Dashboard</span>
        </a>
        <a href="datasiswa.php" class="flex flex-col items-center justify-center py-2 px-3 rounded-lg bg-orange-100 text-orange-600 font-semibold text-sm transition-all duration-200">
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