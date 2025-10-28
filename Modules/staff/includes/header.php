<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Real Estate ERP</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <header class="topbar glass">
        <div class="logo">
            <i class="fa-solid fa-building"></i>
            <span>Real<span>Estate</span> ERP</span>
        </div>
        <div class="user-info">
            <span class="admin-name">
                <?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_role']) : 'Guest' ?>
            </span>

            <a href="logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </header>