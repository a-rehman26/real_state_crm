<?php
session_start();
include('../../config/db.php');
include('./includes/header.php');
include('./includes/sidebar.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$userId = $_SESSION['user_id'];

$q = "SELECT c.*, u.name AS sender_name, p.name AS property_name 
      FROM chats c
      JOIN users u ON c.sender_id = u.id
      JOIN properties p ON c.property_id = p.id
      WHERE c.receiver_id = ?
      ORDER BY c.created_at DESC";
$stmt = $conn->prepare($q);
$stmt->bind_param('i', $userId);
$stmt->execute();
$res = $stmt->get_result();
?>

<main class="main-content glass">
    <h2 class="page-title"><i class="fa-solid fa-comments"></i> Messages</h2>

    <div class="chat-container">
        <?php if ($res->num_rows > 0): ?>
            <?php while ($row = $res->fetch_assoc()): ?>
                <div class="chat-card glass">
                    <h3><i class="fa-solid fa-house"></i> <?= htmlspecialchars($row['property_name']) ?></h3>
                    <p><strong>From:</strong> <?= htmlspecialchars($row['sender_name']) ?></p>
                    <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                    <small><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No messages yet.</p>
        <?php endif; ?>
    </div>
</main>

<style>
    .chat-container {
        padding: 20px;
        display: grid;
        gap: 20px;
    }

    .chat-card {
        border-left: 4px solid var(--neon-blue);
        padding: 15px;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.2);
    }

    .chat-card h3 {
        color: var(--neon-pink);
        margin-bottom: 5px;
    }

    .chat-card p {
        color: #ccc;
        margin: 3px 0;
    }

    .chat-card small {
        color: #888;
    }
</style>