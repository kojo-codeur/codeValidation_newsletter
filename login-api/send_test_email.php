<?php
session_start();
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Accès non autorisé']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['subject']) || !isset($data['content'])) {
    echo json_encode(['success' => false, 'error' => 'Données manquantes']);
    exit;
}

require_once 'includes/mailer.php';
$mailer = new Mailer();

// Envoyer l'email de test à l'admin
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$admin = $stmt->fetch();

if ($admin && $mailer->sendNewsletter($admin['email'], "[TEST] " . $data['subject'], $data['content'])) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Erreur d\'envoi']);
}
?>