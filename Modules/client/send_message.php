<?php
session_start();
include('../../config/db.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Login required']);
    exit;
}

$userId = $_SESSION['user_id'];
$ownerId = isset($_POST['owner_id']) ? intval($_POST['owner_id']) : 0;
$propertyId = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;
$message = trim($_POST['message'] ?? '');

if ($propertyId <= 0 || $ownerId <= 0 || $message === '') {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid data']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO chats (property_id, sender_id, receiver_id, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param('iiis', $propertyId, $userId, $ownerId, $message);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'msg' => $conn->error]);
}
