<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit;
}

include('./includes/header.php');
include('./includes/sidebar.php');
include('../../config/db.php'); // ✅ Include DB connection

// --- Fetch Counts ---
$staffCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'staff'"))['total'];
$clientCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'client'"))['total'];
$propertyCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM properties"))['total'];
?>

<main class="main-content" id="main-content">
    <h1 class="page-title"><i class="fa-solid fa-gauge-high"></i> Dashboard Overview</h1>

    <div class="cards-grid">
        <div class="card glass">
            <div class="icon"><i class="fa-solid fa-users"></i></div>
            <h2><?= $staffCount ?></h2>
            <p>Total Staff</p>
        </div>

        <!-- <div class="card glass">
            <div class="icon"><i class="fa-solid fa-handshake"></i></div>
            <h2><?= $clientCount ?></h2>
            <p>Total Clients</p>
        </div> -->

        <div class="card glass">
            <div class="icon"><i class="fa-solid fa-building"></i></div>
            <h2><?= $propertyCount ?></h2>
            <p>Properties Listed</p>
        </div>

        <!-- <div class="card glass">
            <div class="icon"><i class="fa-solid fa-calendar-check"></i></div>
            <h2>0</h2>
            <p>Active Bookings</p>
        </div> -->
    </div>
</main>

</body>

</html>