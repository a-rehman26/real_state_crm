<?php
session_start();
include('../../config/db.php');
include('./includes/header.php');
include('./includes/sidebar.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch wishlisted properties
$sql = "SELECT p.*, c.name AS category, c.purpose, u.name AS owner 
        FROM wishlists w
        JOIN properties p ON w.property_id = p.id
        JOIN property_categories c ON p.category_id = c.id
        JOIN users u ON p.user_id = u.id
        WHERE w.user_id = $user_id
        ORDER BY w.id DESC";

$res = $conn->query($sql);

// Debugging help (optional — comment out later)
if (!$res) {
    die("<pre>SQL Error: " . $conn->error . "\nQuery: " . $sql . "</pre>");
}
?>

<main class="main-content glass">
    <h2 class="page-title"><i class="fa-solid fa-heart"></i> My Wishlist</h2>

    <div class="property-grid">
        <?php if ($res->num_rows > 0): ?>
            <?php while ($r = $res->fetch_assoc()): ?>
                <div class="property-card">
                    <div class="image-container">
                        <?php if (!empty($r['image'])): ?>
                            <img src="./uploads/<?= htmlspecialchars($r['image']) ?>" alt="Property">
                        <?php else: ?>
                            <img src="./uploads/no-image.png" alt="No Image">
                        <?php endif; ?>

                        <button class="wishlist-btn active" data-id="<?= $r['id'] ?>">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>

                    <div class="details">
                        <h3><?= htmlspecialchars($r['name']) ?></h3>
                        <p><i class="fa-solid fa-layer-group"></i> <?= htmlspecialchars($r['category']) ?> (<?= ucfirst($r['purpose']) ?>)</p>
                        <p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($r['address']) ?></p>
                        <p><i class="fa-solid fa-money-bill"></i> Rs <?= number_format($r['price']) ?></p>

                        <button class="contact-btn" data-owner="<?= $r['user_id'] ?>">
                            <i class="fa-solid fa-message"></i> Contact Owner
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:#aaa;">You haven’t added any properties to your wishlist yet!</p>
        <?php endif; ?>
    </div>
</main>

<style>
    .property-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        padding: 20px;
    }

    .property-card {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s;
    }

    .property-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
    }

    .image-container {
        position: relative;
    }

    .image-container img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .wishlist-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(0, 0, 0, 0.5);
        border: none;
        color: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        cursor: pointer;
        font-size: 18px;
    }

    .wishlist-btn.active {
        background: #ff0066;
        color: #fff;
    }

    .details {
        padding: 15px;
    }

    .details h3 {
        font-size: 18px;
        margin-bottom: 8px;
    }

    .details p {
        font-size: 14px;
        color: #ccc;
        margin-bottom: 6px;
    }

    .contact-btn {
        width: 100%;
        background: #00e7ff;
        border: none;
        padding: 10px;
        border-radius: 8px;
        color: #000;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .contact-btn:hover {
        background: #0096ff;
        color: white;
    }
</style>