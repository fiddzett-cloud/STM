<?php
session_start();
require "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* DELETE */
if (isset($_POST['action']) && $_POST['action'] === 'delete_message') {
    $msg_id = (int) $_POST['message_id'];
    $stmt = $koneksi->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->bind_param("i", $msg_id);
    $stmt->execute();
    $stmt->close();

    header("Location: feedback.php?user_id=" . (int)$_GET['user_id']);
    exit;
}
    
/* SEND */
if (isset($_POST['reply']) && isset($_POST['user_id'])) {
    $user_id = (int) $_POST['user_id'];
    $msg = trim($_POST['reply']);

    if (!empty($msg)) {
        $stmt = $koneksi->prepare("
            INSERT INTO messages (id_user, sender, message, created_at)
            VALUES (?, 'admin', ?, NOW())
        ");
        $stmt->bind_param("is", $user_id, $msg);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: feedback.php?user_id=" . $user_id);
    exit;
}

/* USER */
$selected_user = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;
$userData = null;

if ($selected_user) {
    $stmtUser = $koneksi->prepare("SELECT nama FROM users WHERE id_user = ?");
    $stmtUser->bind_param("i", $selected_user);
    $stmtUser->execute();
    $userData = $stmtUser->get_result()->fetch_assoc();
    $stmtUser->close();
}

/* CHAT */
if ($selected_user) {
    $stmt = $koneksi->prepare("
        SELECT id, sender, message, created_at
        FROM messages
        WHERE id_user = ?
        ORDER BY created_at ASC
    ");
    $stmt->bind_param("i", $selected_user);
    $stmt->execute();
    $convQ = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Chat WA Style</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#e5ddd5]">

<div class="max-w-5xl mx-auto h-screen flex flex-col shadow-lg">

<?php if ($selected_user && $userData): ?>

    <!-- HEADER -->
    <div class="bg-orange-500 text-white p-4 flex items-center gap-3 shadow">
        <a href="daftarfeedback.php" class="text-white text-lg">←</a>

        <img src="../img/logostm.png" class="h-10 bg-white rounded-full p-1">

        <div>
            <h2 class="font-semibold"><?= htmlspecialchars($userData['nama']) ?></h2>
            <p class="text-xs text-orange-100">online</p>
        </div>
    </div>

    <!-- CHAT AREA -->
    <div id="chatBox" class="flex-1 overflow-y-auto p-4 relative"
        style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">

        <!-- LOGO WATERMARK -->
        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">
            <img src="../img/logo-stm.png" class="h-40 opacity-10">
        </div>

        <div class="space-y-2 relative z-10">

        <?php while ($m = $convQ->fetch_assoc()): ?>

            <?php if ($m['sender'] === 'admin'): ?>
                <!-- ADMIN -->
                <div class="flex justify-end">
                    <div class="bg-orange-400 text-white px-4 py-2 rounded-xl rounded-br-none max-w-xs shadow">
                        <p><?= nl2br(htmlspecialchars($m['message'])) ?></p>
                        <span class="text-[10px] block text-right mt-1 text-orange-100">
                            <?= date('H:i', strtotime($m['created_at'])) ?>
                        </span>
                    </div>
                </div>

            <?php else: ?>
                <!-- USER -->
                <div class="flex justify-start">
                    <div class="bg-white px-4 py-2 rounded-xl rounded-bl-none max-w-xs shadow">
                        <p><?= nl2br(htmlspecialchars($m['message'])) ?></p>
                        <span class="text-[10px] text-gray-400 mt-1 block">
                            <?= date('H:i', strtotime($m['created_at'])) ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>

        <?php endwhile; ?>

        </div>

    </div>

    <!-- INPUT -->
    <div class="bg-white p-3 flex items-center gap-2 border-t">

        <form method="post" class="flex w-full gap-2 items-center">
            <input type="hidden" name="user_id" value="<?= $selected_user ?>">

            <textarea
                name="reply"
                rows="1"
                placeholder="Ketik pesan..."
                class="flex-1 border rounded-full px-4 py-2 resize-none focus:outline-none focus:ring-2 focus:ring-orange-300"
                required></textarea>

            <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-full shadow">
                ➤
            </button>
        </form>

    </div>

<?php else: ?>

    <div class="flex flex-col items-center justify-center h-full text-gray-500 gap-4">
        <img src="../img/logo-stm.png" class="h-24 opacity-30">
        Pilih user untuk mulai chat
    </div>

<?php endif; ?>

</div>

<script>
const chatBox = document.getElementById("chatBox");
if(chatBox){
    chatBox.scrollTop = chatBox.scrollHeight;
}
</script>

</body>
</html>