<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit;
}

include('../../config/db.php');
include('./includes/header.php');
include('./includes/sidebar.php');

// Fetch users
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
?>

<main class="main-content" id="main-content">
    <h1 class="page-title"><i class="fa-solid fa-users"></i> Manage Users</h1>

    <div class="table-container glass">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody style="text-align: center;">
                <?php if (mysqli_num_rows($result) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td> *** </td>
                            <td><?= htmlspecialchars($row['role']); ?></td>
                            <td><?= htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6" class="no-data">No users found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

</body>

</html>