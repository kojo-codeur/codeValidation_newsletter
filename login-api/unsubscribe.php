<?php
require_once 'includes/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $error = "Veuillez entrer votre adresse email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } else {

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $updateStmt = $pdo->prepare("UPDATE users SET newsletter_subscribed = 1 WHERE email = ?");
            if ($updateStmt->execute([$email])) {
                $success = "Vous êtes maintenant abonné à notre newsletter !";
                header("Location: index.php");
                exit();
            } else {
                $error = "Une erreur s'est produite. Veuillez réessayer.";
                header("Location: index.php");
                exit();
            }
        } else {

            $insertStmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (?, NOW())");
            if ($insertStmt->execute([$email])) {
                $success = "Vous êtes maintenant abonné à notre newsletter !";
                header("Location: index.php");
                exit();
            } else {
                $error = "Cet email est déjà abonné à notre newsletter.";
                header("Location: index.php");
                exit();
            }
        }
        

        if ($success) {
            $_SESSION['newsletter_success'] = $success;
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['newsletter_error'] = $error;
            header("Location: index.php");
            exit();
        }
        
        header("Location: index.php");
        exit();
    }
}


header("Location: index.php");
exit();
?>