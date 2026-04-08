<?php
session_start();
include "../config/config.php";

/* AUTH */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* REPLY */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['reply']) && !empty($_POST['user_id'])) {
    $user_id = (int) $_POST['user_id'];
    $msg = mysqli_real_escape_string($koneksi, $_POST['reply']);

    mysqli_query($koneksi,
        "INSERT INTO messages (id_user, sender, message)
         VALUES ($user_id, 'admin', '$msg')"
    );

    header("Location: feedback.php?user_id=$user_id");
    exit;
}

/* DATA */
$selected_user = isset($_GET['user_id']) ? (int) $_GET['user_id'] : null;

$usersQ = mysqli_query($koneksi,
    "SELECT u.id_user, u.nama, MAX(m.created_at) AS last_message
     FROM users u
     LEFT JOIN messages m ON u.id_user = m.id_user
     GROUP BY u.id_user
     ORDER BY last_message DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feedback - SuaraSiswa</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-gradient-to-br from-slate-50 to-orange-50 text-gray-800 pb-24">


<main class="max-w-7xl mx-auto">

       
<div class="flex min-h-screen">

    <!-- MAIN -->
    <main class="flex-1 p-8">
            </a>

        </nav>


    </aside>

    <!-- MAIN -->
    <main class="flex-1 p-8">

        <!-- HEADER -->
        <div class="flex items-center gap-4 mb-6">
            <img src="../img/logostm.png" class="h-12">
            <div>
                <h1 class="text-2xl font-bold">Chat Feedback</h1>
                <p class="text-sm text-gray-500">Pilih pengguna untuk mulai chat</p>
            </div>
        </div>

        <!-- LIST CHAT -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            <div class="p-4 border-b font-semibold">
                Daftar Chat
            </div>

            <ul class="divide-y max-h-[70vh] overflow-y-auto">

                <?php while ($u = mysqli_fetch_assoc($usersQ)) : ?>
                <li>
                    <a href="feedback.php?user_id=<?= $u['id_user'] ?>"
                    class="flex items-center gap-4 p-4 transition
                    <?= ($selected_user == $u['id_user'])
                        ? 'bg-orange-100'
                        : 'hover:bg-orange-50' ?>">

                        <!-- FOTO / ICON -->
                        <div class="w-12 h-12 rounded-full bg-orange-200 flex items-center justify-center text-orange-600 font-bold">
                            <?= strtoupper(substr($u['nama'],0,1)) ?>
                        </div>

                        <!-- INFO -->
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">
                                <?= htmlspecialchars($u['nama']) ?>
                            </div>

                            <div class="text-xs text-gray-500">
                                Terakhir chat:
                                <?= $u['last_message'] ? date('d M Y H:i', strtotime($u['last_message'])) : 'Belum ada chat' ?>
                            </div>
                        </div>

                        <!-- STATUS DOT -->
                        <div class="w-3 h-3 bg-green-400 rounded-full"></div>

                    </a>
                </li>
                <?php endwhile; ?>

            </ul>

        </div>

        <!-- BACK -->
        <div class="mt-6">
            <a href="dashboard.php"
            class="inline-block px-5 py-2 bg-gray-500 text-white rounded-xl hover:bg-gray-600 transition">
                ← Kembali
            </a>
        </div>

    </main>

</div>

<script>
// Mobile menu toggle
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenu.classList.toggle('hidden');
});
</script>



</body>
</html>