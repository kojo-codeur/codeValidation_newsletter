<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'Accès non autorisé']);
    exit;
}

$stmt = $pdo->prepare("SELECT content FROM newsletter_templates WHERE id = ?");
$stmt->execute([$_GET['id']]);
$template = $stmt->fetch();

if ($template) {
    echo json_encode(['success' => true, 'content' => $template['content']]);
} else {
    echo json_encode(['success' => false, 'error' => 'Template non trouvé']);
}
?>