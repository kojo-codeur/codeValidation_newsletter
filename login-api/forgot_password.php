<?php
require_once 'includes/config.php';

$error = '';
$success = '';
$email = '';
$attempts = 0;
$max_attempts = 3;
$lockout_time = 900;

if (isset($_SESSION['reset_attempts'])) {
    $last_attempt = $_SESSION['reset_attempts']['time'];
    if (time() - $last_attempt < $lockout_time) {
        $attempts = $_SESSION['reset_attempts']['count'];
        if ($attempts >= $max_attempts) {
            $remaining_time = $lockout_time - (time() - $last_attempt);
            $error = "Trop de tentatives. Veuillez réessayer dans " . ceil($remaining_time / 60) . " minutes.";
        }
    } else {
        unset($_SESSION['reset_attempts']);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($error)) {
    $email = trim($_POST['email']);
    

    if (empty($email)) {
        $error = "Veuillez entrer votre adresse email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } elseif (strlen($email) > 255) {
        $error = "L'adresse email est trop longue.";
    } else {

        $stmt = $pdo->prepare("SELECT id, username, email, verified FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {

            if (!$user['verified']) {
                $error = "Ce compte n'est pas vérifié. Veuillez d'abord vérifier votre email.";
            } else {

                try {
                    $reset_token = bin2hex(random_bytes(32));
                } catch (Exception $e) {
                    $reset_token = hash('sha256', uniqid(mt_rand(), true) . microtime(true));
                }
                
                $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
                $created_at = date('Y-m-d H:i:s');
                

                $updateStmt = $pdo->prepare("
                    UPDATE users 
                    SET reset_token = ?, 
                        reset_token_expires = ?, 
                        reset_token_created = ?,
                        updated_at = NOW(),
                        reset_expires = DATE_ADD(NOW(), INTERVAL 24 HOUR)
                    WHERE id = ?
                ");
                
                if ($updateStmt->execute([$reset_token, $expires_at, $created_at, $user['id']])) {

                    $stmt = $pdo->prepare("
                        INSERT INTO password_reset_attempts 
                        (user_id, email, ip_address, user_agent, created_at) 
                        VALUES (?, ?, ?, ?, NOW())
                    ");
                    $stmt->execute([
                        $user['id'],
                        $email,
                        $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
                        $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
                    ]);
                    

                    $max_retries = 3;
                    $email_sent = false;
                    
                    for ($retry = 1; $retry <= $max_retries; $retry++) {
                        try {
                            require_once 'includes/mailer.php';
                            $mailer = new Mailer();
                            $email_sent = $mailer->sendPasswordResetEmail($email, $reset_token);
                            
                            if ($email_sent) {
                                break;
                            }
                            
                            if ($retry < $max_retries) {
                                sleep(2 * $retry); 
                            }
                        } catch (Exception $e) {
                            error_log("Tentative $retry échouée pour $email: " . $e->getMessage());
                        }
                    }
                    
                    if ($email_sent) {
                        $success = "Un lien de réinitialisation a été envoyé à votre adresse email.";
                        

                        $log_message = sprintf(
                            "[%s] RESET - Email: %s - IP: %s - User-Agent: %s\n",
                            date('Y-m-d H:i:s'),
                            $email,
                            $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
                            $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
                        );
                        
                        $log_dir = __DIR__ . '/../logs/';
                        if (!file_exists($log_dir)) {
                            @mkdir($log_dir, 0755, true);
                        }
                        
                        $log_file = $log_dir . 'password_reset.log';
                        @file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
                        
                        unset($_SESSION['reset_attempts']);
                    } else {
                        
                        $_SESSION['reset_backup_' . md5($email)] = [
                            'token' => $reset_token,
                            'expires' => $expires_at,
                            'email' => $email,
                            'timestamp' => time()
                        ];
                        
                        $error = "Erreur lors de l'envoi de l'email. Le token a été sauvegardé. Contactez l'administrateur.";
                    }
                } else {
                    $error = "Une erreur s'est produite lors de la génération du token.";
                }
            }
        } else {
            
            if (!isset($_SESSION['reset_attempts'])) {
                $_SESSION['reset_attempts'] = ['count' => 1, 'time' => time()];
            } else {
                $_SESSION['reset_attempts']['count']++;
                $_SESSION['reset_attempts']['time'] = time();
            }
            
            $log_message = sprintf(
                "[%s] FAILED_RESET - Email: %s - IP: %s - Reason: Email not found\n",
                date('Y-m-d H:i:s'),
                $email,
                $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
            );
            
            $log_dir = __DIR__ . '/../logs/';
            if (!file_exists($log_dir)) {
                @mkdir($log_dir, 0755, true);
            }
            
            $log_file = $log_dir . 'failed_attempts.log';
            @file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
            
            $success = "Si votre email existe dans notre système, vous recevrez un lien de réinitialisation.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié | SecureAuth</title>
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
            display: flex;
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            min-height: 700px;
        }
        
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .auth-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
            background-size: cover;
        }
        
        .auth-brand {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }
        
        .brand-logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .auth-brand h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .auth-brand p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .password-recovery-info {
            position: relative;
            z-index: 1;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .info-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
        }
        
        .info-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .info-card p {
            font-size: 0.9rem;
            opacity: 0.9;
            line-height: 1.5;
        }
        
        .auth-right {
            flex: 1.5;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .auth-form-container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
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
        
        .auth-alert i {
            font-size: 1.2rem;
        }
        
        .auth-form {
            width: 100%;
        }
        
        .input-group {
            margin-bottom: 30px;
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
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        .input-group input:focus + .input-underline {
            width: 100%;
        }
        
        .input-underline {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--primary-color);
            transition: var(--transition);
            border-radius: 0 0 var(--radius) var(--radius);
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
        
        .recovery-note {
            background: rgba(52, 152, 219, 0.1);
            border-left: 4px solid var(--info-color);
            padding: 20px;
            border-radius: 10px;
            margin: 25px 0;
        }
        
        .recovery-note p {
            margin: 0;
            font-size: 0.95rem;
            color: var(--dark-color);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            line-height: 1.6;
        }
        
        .recovery-note i {
            color: var(--info-color);
            margin-top: 3px;
            font-size: 1.1rem;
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
            margin-top: 20px;
            font-family: inherit;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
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
        
        .attempts-warning {
            background: rgba(243, 156, 18, 0.1);
            border-left: 4px solid var(--warning-color);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d35400;
        }
        
        .attempts-warning i {
            font-size: 1.2rem;
            color: var(--warning-color);
        }
        
        .alternative-options {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid var(--border-color);
        }
        
        .alternative-options h4 {
            text-align: center;
            margin-bottom: 20px;
            color: var(--gray-color);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .options-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .option-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 15px;
            border: 2px solid var(--border-color);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--gray-color);
            transition: var(--transition);
            text-align: center;
            background: white;
        }
        
        .option-btn i {
            font-size: 1.5rem;
            margin-bottom: 10px;
            transition: var(--transition);
        }
        
        .option-btn span {
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .option-btn:hover {
            background: rgba(67, 97, 238, 0.05);
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .option-btn:hover i {
            transform: scale(1.1);
        }
        
        .auth-footer {
            margin-top: 40px;
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid var(--border-color);
        }
        
        .auth-footer p {
            color: var(--gray-color);
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        
        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .auth-footer a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }
        
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-color);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .back-home:hover {
            color: var(--primary-color);
            gap: 12px;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @media (max-width: 992px) {
            .auth-container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .auth-left, .auth-right {
                padding: 30px;
            }
            
            .auth-left {
                border-radius: var(--radius) var(--radius) 0 0;
            }
            
            .auth-right {
                border-radius: 0 0 var(--radius) var(--radius);
            }
            
            .options-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
        
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .auth-container {
                min-height: auto;
            }
            
            .auth-left, .auth-right {
                padding: 25px 20px;
            }
            
            .auth-header h2 {
                font-size: 1.8rem;
            }
            
            .brand-logo {
                width: 60px;
                height: 60px;
                font-size: 2rem;
            }
            
            .auth-brand h1 {
                font-size: 2rem;
            }
        }
        
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        
        <div class="auth-right">
            <div class="auth-form-container">
                <div class="auth-header">
                    <h2>Mot de passe oublié ?</h2>
                    <p>Nous allons vous aider à récupérer l'accès à votre compte</p>
                    
                    <?php if ($attempts > 0): ?>
                    <div class="attempts-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>
                            Tentatives restantes : <?php echo $max_attempts - $attempts; ?> sur <?php echo $max_attempts; ?>.<br>
                            Après <?php echo $max_attempts; ?> échecs, attendez 15 minutes.
                        </span>
                    </div>
                    <?php endif; ?>
                    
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
                </div>
                
                <form method="POST" action="" class="auth-form" id="forgotForm" novalidate>
                    <div class="input-group">
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input type="email" 
                               name="email" 
                               id="emailInput"
                               placeholder="Adresse email associée à votre compte" 
                               required
                               value="<?php echo htmlspecialchars($email); ?>"
                               <?php echo ($attempts >= $max_attempts) ? 'disabled' : ''; ?>
                               maxlength="255"
                               autocomplete="email"
                               autocapitalize="off"
                               autocorrect="off"
                               spellcheck="false">
                        <div class="input-underline"></div>
                        <div class="input-feedback" id="emailFeedback"></div>
                    </div>
                    
                    <div class="recovery-note">
                        <p>
                            <i class="fas fa-info-circle"></i>
                            <span>
                                <strong>Instructions :</strong> Entrez l'adresse email associée à votre compte vérifié. 
                                Vous recevrez un lien sécurisé pour réinitialiser votre mot de passe. 
                                Ce lien est valable 1 heure et peut être utilisé une seule fois.
                            </span>
                        </p>
                    </div>
                    
                    <button type="submit" 
                            class="submit-btn" 
                            id="submitBtn"
                            <?php echo ($attempts >= $max_attempts) ? 'disabled' : ''; ?>>
                        <i class="fas fa-paper-plane"></i>
                        <span id="submitText">Envoyer le lien de réinitialisation</span>
                        <div class="spinner" style="display: none;"></div>
                    </button>
                    
                    <div class="alternative-options">
                        <h4>Autres options disponibles :</h4>
                        <div class="options-grid">
                            <a href="login.php" class="option-btn">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Se connecter</span>
                            </a>
                            <a href="register.php" class="option-btn">
                                <i class="fas fa-user-plus"></i>
                                <span>Créer un compte</span>
                            </a>
                            <a href="index.php" class="option-btn">
                                <i class="fas fa-home"></i>
                                <span>Retour à l'accueil</span>
                            </a>
                        </div>
                    </div>
                </form>
                
                <div class="auth-footer">
                    <p>Vous vous souvenez de votre mot de passe ? <a href="login.php">Se connecter maintenant</a></p>
                    <a href="index.php" class="back-home">
                        <i class="fas fa-arrow-left"></i>
                        Retour à la page d'accueil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        
        const MAX_ATTEMPTS = <?php echo $max_attempts; ?>;
        const LOCKOUT_TIME = <?php echo $lockout_time; ?> * 1000; 
        const EMAIL_REGEX = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)+$/;
        
        const form = document.getElementById('forgotForm');
        const emailInput = document.getElementById('emailInput');
        const emailFeedback = document.getElementById('emailFeedback');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitSpinner = submitBtn.querySelector('.spinner');
        
        
        let attempts = <?php echo $attempts; ?>;
        let lastAttemptTime = <?php echo isset($_SESSION['reset_attempts']['time']) ? $_SESSION['reset_attempts']['time'] * 1000 : 0; ?>;
        
        
        function checkLocalLockout() {
            if (attempts >= MAX_ATTEMPTS) {
                const now = Date.now();
                if (now - lastAttemptTime < LOCKOUT_TIME) {
                    const remainingMinutes = Math.ceil((LOCKOUT_TIME - (now - lastAttemptTime)) / 60000);
                    showError(`Veuillez réessayer dans ${remainingMinutes} minute${remainingMinutes > 1 ? 's' : ''}.`);
                    disableForm();
                    return true;
                } else {
        
                    attempts = 0;
                    lastAttemptTime = 0;
                    enableForm();
                }
            }
            return false;
        }
        
        function disableForm() {
            emailInput.disabled = true;
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.7';
            submitBtn.style.cursor = 'not-allowed';
        }
        
        function enableForm() {
            emailInput.disabled = false;
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
        }
        
        function showError(message) {
            emailFeedback.textContent = message;
            emailFeedback.className = 'input-feedback error';
            emailInput.style.borderColor = 'var(--danger-color)';
        }
        
        function showSuccess(message) {
            emailFeedback.textContent = message;
            emailFeedback.className = 'input-feedback success';
            emailInput.style.borderColor = 'var(--success-color)';
        }
        
        function clearFeedback() {
            emailFeedback.textContent = '';
            emailFeedback.className = 'input-feedback';
            emailInput.style.borderColor = 'var(--border-color)';
        }
        
        emailInput.addEventListener('input', function() {
            const email = this.value.trim();
            
            if (email === '') {
                clearFeedback();
                return;
            }
            
            if (email.length > 255) {
                showError('L\'email est trop long (max 255 caractères)');
                return;
            }
            
            if (!EMAIL_REGEX.test(email)) {
                showError('Format d\'email invalide');
                return;
            }
            
            const parts = email.split('@');
            const domain = parts[1];
            
            if (domain) {
                const domainParts = domain.split('.');
                if (domainParts.length < 2 || domainParts[domainParts.length - 1].length < 2) {
                    showError('Domaine email invalide');
                    return;
                }
            }
            
            showSuccess('Format email valide');
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            checkLocalLockout();
            
            if (!emailInput.disabled) {
                setTimeout(() => {
                    emailInput.focus();
                    emailInput.select();
                }, 300);
            }
        });
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (checkLocalLockout()) {
                return false;
            }
            
            const email = emailInput.value.trim();
            
            if (email === '') {
                showError('Veuillez entrer votre adresse email');
                emailInput.focus();
                return false;
            }
            
            if (!EMAIL_REGEX.test(email)) {
                showError('Format d\'email invalide');
                emailInput.focus();
                emailInput.select();
                return false;
            }
            
            submitText.textContent = 'Envoi en cours...';
            submitSpinner.style.display = 'block';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                form.submit();
            }, 500);
            
            return true;
        });
        
        function updateLockoutTimer() {
            if (attempts >= MAX_ATTEMPTS) {
                const now = Date.now();
                const elapsed = now - lastAttemptTime;
                
                if (elapsed < LOCKOUT_TIME) {
                    const remaining = LOCKOUT_TIME - elapsed;
                    const minutes = Math.ceil(remaining / 60000);
                    
                    setTimeout(updateLockoutTimer, 60000);
                } else {
        
                    attempts = 0;
                    lastAttemptTime = 0;
                    enableForm();
                }
            }
        }
        
        if (attempts >= MAX_ATTEMPTS) {
            updateLockoutTimer();
        }
        
        let isSubmitting = false;
        form.addEventListener('submit', function() {
            if (isSubmitting) {
                return false;
            }
            isSubmitting = true;
            return true;
        });
        
        window.addEventListener('pageshow', function() {
            isSubmitting = false;
        });
        
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            if (email !== '' && EMAIL_REGEX.test(email)) {
        
                this.style.boxShadow = '0 0 0 3px rgba(46, 204, 113, 0.2)';
                setTimeout(() => {
                    this.style.boxShadow = '';
                }, 1000);
            }
        });
    </script>
</body>
</html>