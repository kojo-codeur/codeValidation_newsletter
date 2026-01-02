<?php
session_start();
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non autorisé']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['notification_id'])) {
    echo json_encode(['success' => false, 'error' => 'Données manquantes']);
    exit;
}

$stmt = $pdo->prepare("UPDATE user_notifications SET is_read = 1 WHERE user_id = ? AND notification_id = ?");
$stmt->execute([$_SESSION['user_id'], $data['notification_id']]);

echo json_encode(['success' => true]);
?>