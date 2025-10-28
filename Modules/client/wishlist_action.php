<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

session_start();
include('../../config/db.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Login required']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$property_id = intval($_POST['property_id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$property_id) {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid property ID']);
    exit;
}

if ($action === 'add') {
    $check = $conn->query("SELECT id FROM wishlists WHERE user_id=$user_id AND property_id=$property_id");
    if ($check && $check->num_rows === 0) {
        $conn->query("INSERT INTO wishlists (user_id, property_id) VALUES ($user_id, $property_id)");
    }
    echo json_encode(['status' => 'added']);
} elseif ($action === 'remove') {
    $conn->query("DELETE FROM wishlists WHERE user_id=$user_id AND property_id=$property_id");
    echo json_encode(['status' => 'removed']);
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid action']);
}
exit;
