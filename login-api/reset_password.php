<?php
require_once 'includes/config.php';

$error = '';
$success = '';
$valid_token = false;
$token = '';
$email = '';
$user_id = null;

if (isset($_GET['token'])) {
    $token = trim($_GET['token']);
    
    if (empty($token)) {
        $error = "Token manquant.";
    } else {

        $clean_token = preg_replace('/[^a-f0-9]/i', '', $token);
        
        error_log("DEBUG - Token reçu: $token");
        error_log("DEBUG - Token nettoyé: $clean_token");
        
        if (strlen($clean_token) < 20) {
            $error = "Token invalide (trop court).";
        } else {

            $stmt = $pdo->prepare("
                SELECT id, email, reset_token, reset_expires 
                FROM users 
                WHERE reset_token = ?
            ");
            $stmt->execute([$clean_token]);
            $user = $stmt->fetch();
            
            if (!$user) {
                $stmt = $pdo->prepare("
                    SELECT id, email, reset_token, reset_expires 
                    FROM users 
                    WHERE reset_token LIKE ?
                ");
                $like_token = "%" . $clean_token . "%";
                $stmt->execute([$like_token]);
                $user = $stmt->fetch();
            }
            
            if (!$user) {
                $short_token = substr($clean_token, 0, 32);
                $stmt = $pdo->prepare("
                    SELECT id, email, reset_token, reset_expires 
                    FROM users 
                    WHERE reset_token LIKE ?
                ");
                $like_token = "%" . $short_token . "%";
                $stmt->execute([$like_token]);
                $user = $stmt->fetch();
            }
            
            if ($user) {

                error_log("DEBUG - Utilisateur trouvé: " . $user['email']);
                error_log("DEBUG - Token en base: " . $user['reset_token']);
                error_log("DEBUG - Comparaison:");
                error_log("  Token reçu: $clean_token");
                error_log("  Token base: " . $user['reset_token']);
                error_log("  Longueur reçu: " . strlen($clean_token));
                error_log("  Longueur base: " . strlen($user['reset_token']));
                
                $reset_expires = $user['reset_expires'];
                $now = date('Y-m-d H:i:s');
                
                if ($reset_expires && $reset_expires > $now) {
                    $valid_token = true;
                    $user_id = $user['id'];
                    $email = $user['email'];
                    
                    error_log("SUCCESS - Token valide pour: $email");
                } else {
                    $error = "Ce lien de réinitialisation a expiré.";
                    error_log("ERROR - Token expiré. Expiration: $reset_expires, Maintenant: $now");
                }
            } else {
                $error = "Lien de réinitialisation invalide.";
                error_log("ERROR - Token non trouvé: $clean_token");
                
                $stmt = $pdo->prepare("
                    SELECT email, reset_token, reset_expires, 
                           LENGTH(reset_token) as token_len,
                           reset_token 
                    FROM users 
                    WHERE reset_token IS NOT NULL 
                    AND reset_token != ''
                    ORDER BY reset_expires DESC
                ");
                $stmt->execute();
                $all_tokens = $stmt->fetchAll();
                
                error_log("DEBUG - Tokens en base:");
                foreach ($all_tokens as $t) {
                    error_log("  Email: " . $t['email'] . 
                             " | Token: " . substr($t['reset_token'], 0, 50) . 
                             " | Longueur: " . $t['token_len']);
                }
            }
        }
        
        if ($valid_token && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            if (empty($password) || empty($confirm_password)) {
                $error = "Veuillez remplir tous les champs.";
            } elseif (strlen($password) < 8) {
                $error = "Le mot de passe doit contenir au moins 8 caractères.";
            } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $error = "Le mot de passe doit contenir au moins une majuscule et un chiffre.";
            } elseif ($password !== $confirm_password) {
                $error = "Les mots de passe ne correspondent pas.";
            } else {
                
                $checkStmt = $pdo->prepare("
                    SELECT id FROM users 
                    WHERE id = ? 
                    AND reset_token IS NOT NULL
                    AND reset_expires > NOW()
                ");
                $checkStmt->execute([$user_id]);
                
                if ($checkStmt->fetch()) {
                
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    $updateStmt = $pdo->prepare("
                        UPDATE users 
                        SET password = ?, 
                            reset_token = NULL, 
                            reset_expires = NULL,
                            updated_at = NOW()
                        WHERE id = ?
                    ");
                    
                    if ($updateStmt->execute([$hashed_password, $user_id])) {
                        
                        try {
                            $pdo->exec("
                                CREATE TABLE IF NOT EXISTS password_history (
                                    id INT PRIMARY KEY AUTO_INCREMENT,
                                    user_id INT NOT NULL,
                                    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                                    ip_address VARCHAR(45),
                                    INDEX idx_user_id (user_id)
                                )
                            ");
                            
                            $stmt = $pdo->prepare("
                                INSERT INTO password_history 
                                (user_id, ip_address) 
                                VALUES (?, ?)
                            ");
                            $stmt->execute([$user_id, $_SERVER['REMOTE_ADDR'] ?? 'Unknown']);
                        } catch (Exception $e) {
                            error_log("Erreur historique: " . $e->getMessage());
                        }
                        
                        try {
                            require_once 'includes/mailer.php';
                            $mailer = new Mailer();
                            
                            $details = [
                                'email' => $email,
                                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Inconnue',
                                'date' => date('d/m/Y H:i')
                            ];
                            
                            $mailer->sendConfirmationEmail($email, $details);
                            
                        } catch (Exception $e) {
                            error_log("Erreur envoi email confirmation: " . $e->getMessage());
                        }
                        
                        $success = "Mot de passe réinitialisé avec succès !";
                        $valid_token = false;
                        
                        header("refresh:3;url=login.php");
                    } else {
                        $error = "Erreur lors de la mise à jour.";
                    }
                } else {
                    $error = "Le lien n'est plus valide.";
                }
            }
        }
    }
} else {
    $error = "Token manquant dans l'URL.";
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe | SecureAuth</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #bfc6e2ff;
            --secondary-color: #053e64ff;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #3498db;
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
            --gray-color: #6c757d;
            --border-color: #e9ecef;
            --radius: 15px;
            --transition: all 0.3s ease;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #bfc6e2ff 0%, #053e64ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .auth-container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .auth-content {
            padding: 40px;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .auth-header h2 {
            font-size: 2.2rem;
            color: var(--dark-color);
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .auth-header p {
            color: var(--gray-color);
            font-size: 1.1rem;
            margin-bottom: 30px;
        }
        
        .auth-alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.5s ease;
            border-left: 4px solid transparent;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .auth-alert.error {
            background: rgba(231, 76, 60, 0.1);
            border-left-color: var(--danger-color);
            color: #c0392b;
        }
        
        .auth-alert.success {
            background: rgba(46, 204, 113, 0.1);
            border-left-color: var(--success-color);
            color: #27ae60;
        }
        
        .auth-alert.warning {
            background: rgba(243, 156, 18, 0.1);
            border-left-color: var(--warning-color);
            color: #d35400;
        }
        
        .auth-alert i {
            font-size: 1.2rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(191, 198, 226, 0.1);
            padding: 20px;
            border-radius: var(--radius);
            margin-bottom: 30px;
            border: 2px solid var(--primary-color);
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            flex-shrink: 0;
        }
        
        .user-details h4 {
            margin: 0;
            font-size: 0.9rem;
            color: var(--gray-color);
            font-weight: 600;
        }
        
        .user-details p {
            margin: 5px 0 0;
            font-weight: 600;
            color: var(--dark-color);
            word-break: break-all;
        }
        
        .auth-form {
            width: 100%;
        }
        
        .input-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 0;
            top: 0;
            height: 56px;
            width: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-color);
            font-size: 1.2rem;
            z-index: 2;
        }
        
        .input-group input {
            width: 100%;
            height: 56px;
            padding: 0 20px 0 60px;
            border: 2px solid var(--border-color);
            border-radius: var(--radius);
            font-size: 1rem;
            color: var(--dark-color);
            background: var(--light-color);
            transition: var(--transition);
            font-family: inherit;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 3px rgba(191, 198, 226, 0.1);
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-color);
            cursor: pointer;
            font-size: 1.1rem;
            transition: var(--transition);
            padding: 5px;
            border-radius: 5px;
        }
        
        .password-toggle:hover {
            color: var(--primary-color);
            background: rgba(191, 198, 226, 0.1);
        }
        
        .input-feedback {
            position: absolute;
            bottom: -22px;
            left: 0;
            font-size: 0.85rem;
            padding: 2px 8px;
            border-radius: 4px;
            display: none;
        }
        
        .input-feedback.error {
            display: block;
            color: var(--danger-color);
            background: rgba(231, 76, 60, 0.1);
        }
        
        .input-feedback.success {
            display: block;
            color: var(--success-color);
            background: rgba(46, 204, 113, 0.1);
        }
        
        .password-strength {
            margin: 20px 0;
        }
        
        .strength-bar {
            height: 6px;
            background: var(--border-color);
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 8px;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 3px;
            transition: var(--transition);
        }
        
        .strength-text {
            font-size: 0.85rem;
            color: var(--gray-color);
            text-align: center;
        }
        
        .password-requirements {
            background: rgba(243, 156, 18, 0.1);
            border-left: 4px solid var(--warning-color);
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .password-requirements h4 {
            margin: 0 0 10px;
            color: var(--dark-color);
            font-size: 0.95rem;
            font-weight: 600;
        }
        
        .requirements-list {
            display: grid;
            gap: 8px;
        }
        
        .requirement {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--danger-color);
        }
        
        .requirement.valid {
            color: var(--success-color);
        }
        
        .requirement i {
            font-size: 0.9rem;
        }
        
        .security-note {
            background: rgba(46, 204, 113, 0.1);
            border-left: 4px solid var(--success-color);
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0 30px;
        }
        
        .security-note p {
            margin: 0;
            font-size: 0.9rem;
            color: #27ae60;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }
        
        .submit-btn {
            width: 100%;
            height: 56px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
            font-family: inherit;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(191, 198, 226, 0.3);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }
        
        .success-message,
        .expired-message {
            text-align: center;
            padding: 40px 20px;
        }
        
        .success-icon,
        .expired-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .success-icon {
            color: var(--success-color);
        }
        
        .expired-icon {
            color: var(--warning-color);
        }
        
        .success-message h3,
        .expired-message h3 {
            margin-bottom: 15px;
            color: var(--dark-color);
            font-size: 1.8rem;
        }
        
        .success-message p,
        .expired-message p {
            color: var(--gray-color);
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        
        .redirect-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 25px 0;
            color: var(--gray-color);
            font-size: 0.95rem;
        }
        
        .redirect-info i {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: var(--radius);
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(191, 198, 226, 0.3);
        }
        
        .auth-footer {
            margin-top: 40px;
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        
        .auth-footer a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-color);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
            padding: 8px 16px;
            border-radius: 8px;
        }
        
        .auth-footer a:hover {
            color: var(--primary-color);
            background: rgba(191, 198, 226, 0.1);
        }
        
        /* Responsive */
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .auth-content {
                padding: 25px 20px;
            }
            
            .auth-header h2 {
                font-size: 1.8rem;
            }
            
            .auth-footer {
                flex-direction: column;
                gap: 10px;
            }
        }
        
        .debug-panel {
            background: rgba(52, 152, 219, 0.1);
            border-left: 4px solid var(--info-color);
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            font-size: 0.9rem;
        }
        
        .debug-panel h4 {
            margin-top: 0;
            color: var(--dark-color);
            font-size: 1rem;
        }
        
        .debug-panel pre {
            background: rgba(0,0,0,0.05);
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-content">
            <div class="auth-header">
                <h2>Nouveau mot de passe</h2>
                <p>Créez un nouveau mot de passe sécurisé</p>
                
                <?php if ($error): ?>
                <div class="auth-alert error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="auth-alert success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['token']) && !$valid_token && !$success): ?>
                <div class="debug-panel">
                    <h4>Informations de débogage :</h4>
                    <p><strong>URL :</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></p>
                    <p><strong>Token reçu :</strong> <?php echo htmlspecialchars($token); ?></p>
                    <p><strong>Token nettoyé :</strong> <?php echo htmlspecialchars($clean_token ?? ''); ?></p>
                    <p><strong>Longueur :</strong> <?php echo strlen($clean_token ?? ''); ?> caractères</p>
                    
                    <?php

                    try {
                        $stmt = $pdo->prepare("
                            SELECT email, reset_token, reset_expires 
                            FROM users 
                            WHERE reset_token IS NOT NULL 
                            ORDER BY reset_expires DESC
                        ");
                        $stmt->execute();
                        $tokens = $stmt->fetchAll();
                        
                        if ($tokens): ?>
                        <h5>Tokens en base de données :</h5>
                        <pre><?php 
                        foreach ($tokens as $t) {
                            echo "Email: " . $t['email'] . "\n";
                            echo "Token: " . $t['reset_token'] . "\n";
                            echo "Expire: " . $t['reset_expires'] . "\n";
                            echo "---\n";
                        }
                        ?></pre>
                        <?php endif;
                    } catch (Exception $e) {
                        echo "<p>Erreur base : " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                    ?>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if ($valid_token && !$success): ?>
            <form method="POST" action="" class="auth-form" id="resetForm">
                
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($email, 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <h4>Réinitialisation pour :</h4>
                        <p><?php echo htmlspecialchars($email); ?></p>
                    </div>
                </div>
                
                <div class="input-group">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input type="password" 
                           name="password" 
                           id="password"
                           placeholder="Nouveau mot de passe" 
                           required
                           minlength="8"
                           oninput="validatePassword()">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </button>
                    <div class="input-feedback" id="passwordFeedback"></div>
                </div>
                
                <div class="password-strength">
                    <div class="strength-bar">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                    <div class="strength-text" id="strengthText">Force du mot de passe</div>
                </div>
                
                <div class="password-requirements">
                    <h4>Exigences :</h4>
                    <div class="requirements-list">
                        <div class="requirement" id="reqLength">
                            <i class="fas fa-times"></i>
                            <span>Au moins 8 caractères</span>
                        </div>
                        <div class="requirement" id="reqUppercase">
                            <i class="fas fa-times"></i>
                            <span>Une majuscule minimum</span>
                        </div>
                        <div class="requirement" id="reqNumber">
                            <i class="fas fa-times"></i>
                            <span>Un chiffre minimum</span>
                        </div>
                    </div>
                </div>
                
                <div class="input-group">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input type="password" 
                           name="confirm_password" 
                           id="confirmPassword"
                           placeholder="Confirmer le mot de passe" 
                           required
                           oninput="validateConfirmPassword()">
                    <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                        <i class="fas fa-eye"></i>
                    </button>
                    <div class="input-feedback" id="confirmFeedback"></div>
                </div>
                
                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-save"></i>
                    <span>Enregistrer le nouveau mot de passe</span>
                </button>
                
                <div class="security-note">
                    <p><i class="fas fa-shield-alt"></i> Votre nouveau mot de passe sera immédiatement activé. Vous serez redirigé vers la page de connexion.</p>
                </div>
            </form>
            <?php elseif ($success): ?>
            <div class="success-message">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Réinitialisation réussie !</h3>
                <p>Votre mot de passe a été changé avec succès.</p>
                <div class="redirect-info">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>Redirection vers la page de connexion...</span>
                </div>
                <a href="login.php" class="btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Se connecter maintenant
                </a>
            </div>
            <?php else: ?>
            <div class="expired-message">
                <div class="expired-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3>Lien expiré ou invalide</h3>
                <p>Ce lien de réinitialisation a expiré ou est invalide.</p>
                <p><small>Veuillez demander un nouveau lien de réinitialisation.</small></p>
                <a href="forgot_password.php" class="btn">
                    <i class="fas fa-redo"></i>
                    Demander un nouveau lien
                </a>
            </div>
            <?php endif; ?>
            
            <div class="auth-footer">
                <a href="login.php">
                    <i class="fas fa-sign-in-alt"></i>
                    Retour à la connexion
                </a>
                <a href="index.php">
                    <i class="fas fa-home"></i>
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>

    <script>
        
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.parentElement.querySelector('.password-toggle i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
        
        function validatePassword() {
            const password = document.getElementById('password').value;
            const feedback = document.getElementById('passwordFeedback');
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            const hasLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[^A-Za-z0-9]/.test(password);
            
            updateRequirement('reqLength', hasLength);
            updateRequirement('reqUppercase', hasUppercase);
            updateRequirement('reqNumber', hasNumber);
            
            let strength = 0;
            if (hasLength) strength += 25;
            if (hasUppercase) strength += 25;
            if (hasNumber) strength += 25;
            if (hasSpecial) strength += 25;
            
            let color, text;
            if (strength === 0) {
                color = '#e74c3c';
                text = 'Très faible';
            } else if (strength <= 50) {
                color = '#e67e22';
                text = 'Faible';
            } else if (strength <= 75) {
                color = '#f1c40f';
                text = 'Moyen';
            } else {
                color = '#2ecc71';
                text = 'Fort';
            }
            
            strengthFill.style.width = strength + '%';
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
            
            if (password === '') {
                feedback.textContent = '';
                feedback.className = 'input-feedback';
                return false;
            }
            
            const errors = [];
            if (!hasLength) errors.push('au moins 8 caractères');
            if (!hasUppercase) errors.push('une majuscule');
            if (!hasNumber) errors.push('un chiffre');
            
            if (errors.length > 0) {
                feedback.textContent = 'Doit contenir : ' + errors.join(', ');
                feedback.className = 'input-feedback error';
                return false;
            } else {
                feedback.textContent = 'Mot de passe valide';
                feedback.className = 'input-feedback success';
                return true;
            }
        }
        
        function validateConfirmPassword() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirmPassword').value;
            const feedback = document.getElementById('confirmFeedback');
            
            if (confirm === '') {
                feedback.textContent = '';
                feedback.className = 'input-feedback';
                return false;
            }
            
            if (confirm !== password) {
                feedback.textContent = 'Les mots de passe ne correspondent pas';
                feedback.className = 'input-feedback error';
                return false;
            } else {
                feedback.textContent = 'Les mots de passe correspondent';
                feedback.className = 'input-feedback success';
                return true;
            }
        }
        
        function updateRequirement(id, isValid) {
            const element = document.getElementById(id);
            const icon = element.querySelector('i');
            
            if (isValid) {
                icon.className = 'fas fa-check';
                icon.style.color = '#2ecc71';
                element.classList.add('valid');
            } else {
                icon.className = 'fas fa-times';
                icon.style.color = '#e74c3c';
                element.classList.remove('valid');
            }
        }
        
        const resetForm = document.getElementById('resetForm');
        if (resetForm) {
            resetForm.addEventListener('submit', function(e) {
                const passwordValid = validatePassword();
                const confirmValid = validateConfirmPassword();
                
                if (!passwordValid || !confirmValid) {
                    e.preventDefault();
                    
                    if (!passwordValid) {
                        document.getElementById('password').focus();
                    } else if (!confirmValid) {
                        document.getElementById('confirmPassword').focus();
                    }
                    
                    return false;
                }
                
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Enregistrement en cours...</span>';
                
                return true;
            });
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const confirm = document.getElementById('confirmPassword');
            
            if (password && password.value) {
                validatePassword();
            }
            if (confirm && confirm.value) {
                validateConfirmPassword();
            }
        });
    </script>
</body>
</html>