<?php
session_start();
include '../../config/db.php';
include('./includes/header.php');
include('./includes/sidebar.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$role = $_SESSION['user_role'] ?? 'client';

// ✅ ADD PROPERTY
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cat = intval($_POST['category_id']);
    $addr = mysqli_real_escape_string($conn, $_POST['address']);
    $price = floatval($_POST['price']);
    $bed = intval($_POST['bedrooms']);
    $bath = intval($_POST['bathrooms']);
    $size = intval($_POST['size_sqft']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    $img = null;
    if (!empty($_FILES['image']['name'])) {
        $img = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "./uploads/" . $img);
    }

    $sql = "INSERT INTO properties 
            (user_id, category_id, name, address, price, bedrooms, bathrooms, size_sqft, description, image) 
            VALUES ($uid, $cat, '$name', '$addr', $price, $bed, $bath, $size, '$desc', '$img')";
    mysqli_query($conn, $sql);
}

// ✅ DELETE
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    if ($role == 'admin')
        $conn->query("DELETE FROM properties WHERE id=$id");
    else
        $conn->query("DELETE FROM properties WHERE id=$id AND user_id=$uid");
}

// ✅ UPDATE
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cat = intval($_POST['category_id']);
    $addr = mysqli_real_escape_string($conn, $_POST['address']);
    $price = floatval($_POST['price']);
    $bed = intval($_POST['bedrooms']);
    $bath = intval($_POST['bathrooms']);
    $size = intval($_POST['size_sqft']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    $conn->query("UPDATE properties 
                  SET name='$name', category_id=$cat, address='$addr', price=$price, 
                      bedrooms=$bed, bathrooms=$bath, size_sqft=$size, description='$desc' 
                  WHERE id=$id");
}

// ✅ FETCH
$cats = $conn->query("SELECT * FROM property_categories ORDER BY name");
$where = ($role == 'admin' || $role == 'staff') ? '' : "WHERE p.user_id=$uid";
$res = $conn->query("SELECT p.*, c.name AS category, c.purpose 
                     FROM properties p 
                     JOIN property_categories c ON p.category_id=c.id 
                     $where ORDER BY p.id DESC");
?>

<main class="main-content glass">
    <h2 class="page-title">🏠 Property Listings</h2>

    <!-- Add Property Form -->
    <form method="POST" enctype="multipart/form-data" class="glass-form">
        <div class="form-grid">
            <input type="text" name="name" placeholder="e.g., 3 Marla House, Commercial Plot..." required>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php while ($c = $cats->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?> (<?= $c['purpose'] ?>)</option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="address" placeholder="e.g., DHA Phase 6, Lahore">
            <input type="number" name="price" placeholder="Price in PKR">
            <input type="number" name="bedrooms" placeholder="No. of Bedrooms">
            <input type="number" name="bathrooms" placeholder="No. of Bathrooms">
            <input type="number" name="size_sqft" placeholder="Total Area (sqft)">
            <textarea name="description" placeholder="Brief property description..."></textarea>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit" name="add" class="btn-primary">➕ Add Property</button>
    </form>

    <!-- Properties Table -->
    <table class="glass-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Purpose</th>
                <th>Address</th>
                <th>Price</th>
                <th>Beds</th>
                <th>Baths</th>
                <th>Size</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($res && $res->num_rows > 0): ?>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?php if ($r['image']): ?><img src="./uploads/<?= $r['image'] ?>" width="60"><?php endif; ?></td>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['category']) ?></td>
                        <td><?= ucfirst($r['purpose']) ?></td>
                        <td><?= htmlspecialchars($r['address']) ?></td>
                        <td>Rs <?= number_format($r['price']) ?></td>
                        <td><?= $r['bedrooms'] ?></td>
                        <td><?= $r['bathrooms'] ?></td>
                        <td><?= $r['size_sqft'] ?> sqft</td>
                        <td>
                            <form method="POST" class="inline-edit">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <input type="text" name="name" value="<?= htmlspecialchars($r['name']) ?>" placeholder="Edit title">
                                <input type="text" name="address" value="<?= htmlspecialchars($r['address']) ?>" placeholder="Edit address">
                                <input type="number" name="price" value="<?= $r['price'] ?>" placeholder="Price">
                                <input type="number" name="bedrooms" value="<?= $r['bedrooms'] ?>" style="width:60px;" placeholder="Beds">
                                <input type="number" name="bathrooms" value="<?= $r['bathrooms'] ?>" style="width:60px;" placeholder="Baths">
                                <input type="number" name="size_sqft" value="<?= $r['size_sqft'] ?>" style="width:80px;" placeholder="Size">
                                <select name="category_id">
                                    <?php
                                    $cc = $conn->query("SELECT * FROM property_categories");
                                    while ($c = $cc->fetch_assoc()) {
                                        $sel = ($c['id'] == $r['category_id']) ? 'selected' : '';
                                        echo "<option value='{$c['id']}' $sel>{$c['name']} ({$c['purpose']})</option>";
                                    }
                                    ?>
                                </select>
                                <button name="update" class="btn-small">💾</button>
                                <a href="?del=<?= $r['id'] ?>" class="btn-delete" onclick="return confirm('Delete property?')">🗑️</a>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="11" style="text-align:center;">No Properties Found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>