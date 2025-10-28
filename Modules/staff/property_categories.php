<?php
session_start();
include '../../config/db.php';
include('./includes/header.php');
include('./includes/sidebar.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

// ✅ ADD CATEGORY
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    if ($name !== '') {
        $conn->query("INSERT INTO property_categories (name, purpose) VALUES ('$name', '$purpose')");
    }
}

// ✅ DELETE CATEGORY
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $conn->query("DELETE FROM property_categories WHERE id=$id");
}

// ✅ UPDATE CATEGORY
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);
    $conn->query("UPDATE property_categories SET name='$name', purpose='$purpose' WHERE id=$id");
}

$res = $conn->query("SELECT * FROM property_categories ORDER BY id DESC");
?>

<main class="main-content glass">
    <h2 class="page-title">🏷️ Property Categories</h2>

    <!-- Add Category -->
    <form method="POST" class="glass-form">
        <div class="form-grid">
            <input type="text" name="name" placeholder="e.g., Apartment, Plot, Office..." required>
            <select name="purpose" required>
                <option value="">Select Purpose</option>
                <option value="sale">For Sale</option>
                <option value="rent">For Rent</option>
            </select>
        </div>
        <button type="submit" name="add" class="btn-primary">➕ Add Category</button>
    </form>

    <!-- Categories Table -->
    <table class="glass-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Purpose</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody style="text-align: center;">
            <?php if ($res && $res->num_rows > 0): ?>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= ucfirst($r['purpose']) ?></td>
                        <td>
                            <form method="POST" class="inline-edit">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <input type="text" name="name" value="<?= htmlspecialchars($r['name']) ?>" placeholder="Edit category name" required>
                                <select name="purpose">
                                    <option value="sale" <?= $r['purpose'] == 'sale' ? 'selected' : '' ?>>Sale</option>
                                    <option value="rent" <?= $r['purpose'] == 'rent' ? 'selected' : '' ?>>Rent</option>
                                </select>
                                <button name="update" class="btn-small">💾</button>
                                <a href="?del=<?= $r['id'] ?>" class="btn-delete" onclick="return confirm('Delete category?')">🗑️</a>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">No categories found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>