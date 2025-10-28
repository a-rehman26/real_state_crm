<?php
include('../../config/db.php');
$id = $_GET['id'];

// Find user_id first
$res = mysqli_query($conn, "SELECT user_id FROM staff WHERE id='$id'");
$row = mysqli_fetch_assoc($res);
$user_id = $row['user_id'];

// Delete both
mysqli_query($conn, "DELETE FROM staff WHERE id='$id'");
mysqli_query($conn, "DELETE FROM users WHERE id='$user_id'");

echo "<script>alert('🗑️ Staff Deleted Successfully!');window.location='staff.php';</script>";
