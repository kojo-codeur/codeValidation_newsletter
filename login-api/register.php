<?php
require_once 'includes/config.php';

redirectIfLoggedIn();

$error = '';
$success = '';
$username = '';
$email = '';
$password_strength = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = "Token de sécurité invalide. Veuillez réessayer.";
    } else {
        $username = cleanInput($_POST['username'] ?? '');
        $email = cleanInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $terms = isset($_POST['terms']) ? true : false;
        
        $errors = [];
        
        if (empty($username)) {
            $errors[] = "Le nom d'utilisateur est obligatoire.";
        } elseif (strlen($username) < 3) {
            $errors[] = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = "Le nom d'utilisateur ne peut contenir que des lettres, chiffres et underscores.";
        }
        
        if (empty($email)) {
            $errors[] = "L'adresse email est obligatoire.";
        } elseif (!isValidEmail($email)) {
            $errors[] = "Adresse email invalide.";
        }
        
        if (empty($password)) {
            $errors[] = "Le mot de passe est obligatoire.";
        } else {
            $password_errors = validatePassword($password);
            if (!empty($password_errors)) {
                $errors = array_merge($errors, $password_errors);
            } elseif ($password !== $confirm_password) {
                $errors[] = "Les mots de passe ne correspondent pas.";
            }
        }
        
        if (!$terms) {
            $errors[] = "Vous devez accepter les conditions d'utilisation.";
        }
        
        if (empty($errors)) {
            try {
                $pdo = getDatabaseConnection();
                
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->rowCount() > 0) {
                    $errors[] = "Cet email est déjà utilisé.";
                } else {
                
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                    $stmt->execute([$username]);
                    
                    if ($stmt->rowCount() > 0) {
                        $errors[] = "Ce nom d'utilisateur est déjà pris.";
                    } else {
                
                        $verification_code = generateVerificationCode();
                        $hashed_password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                        $created_at = date('Y-m-d H:i:s');
                        
                
                        $stmt = $pdo->prepare("
                            INSERT INTO users (username, email, password, verification_code, created_at) 
                            VALUES (?, ?, ?, ?, ?)
                        ");
                        
                        if ($stmt->execute([$username, $email, $hashed_password, $verification_code, $created_at])) {
                            $user_id = $pdo->lastInsertId();
                            
                            $_SESSION['temp_user_id'] = $user_id;
                            $_SESSION['temp_email'] = $email;
                            $_SESSION['temp_username'] = $username;
                            $_SESSION['temp_code'] = $verification_code;
                            
                            try {
                                $email_sent = sendVerificationEmail($email, $verification_code);
                                
                                if ($email_sent) {
                
                                    $_SESSION['register_success'] = true;
                                    header("Location: verify_code.php?email=" . urlencode($email) . "&new=1");
                                    exit();
                                } else {
                
                                    backupVerificationCode($email, $verification_code);
                                    
                                    $_SESSION['email_send_failed'] = true;
                                    header("Location: verify_code.php?email=" . urlencode($email) . "&new=1&retry=1");
                                    exit();
                                }
                            } catch (Exception $e) {
                
                                backupVerificationCode($email, $verification_code);
                                
                                $_SESSION['email_error'] = "Impossible d'envoyer l'email de vérification. Le code a été sauvegardé.";
                                header("Location: verify_code.php?email=" . urlencode($email) . "&new=1&error=email");
                                exit();
                            }
                        } else {
                            $errors[] = "Une erreur s'est produite lors de l'inscription. Veuillez réessayer.";
                        }
                    }
                }
            } catch (PDOException $e) {
                error_log("Database error during registration: " . $e->getMessage());
                $errors[] = "Service temporairement indisponible. Veuillez réessayer dans quelques instants.";
            }
        }
        
        if (!empty($errors)) {
            $error = implode('<br>', array_map('formatError', $errors));
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | SecureAuth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <style>

        .gradient-bg {
            background: linear-gradient(135deg, #bfc6e2ff 0%, #053e64ff 100%);
            min-height: 100vh;
        }
        
        .enhanced-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            border: none;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            background: linear-gradient(135deg, #bfc6e2ff 0%, #053e64ff 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .icon-wrapper i {
            font-size: 2rem;
            color: white;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #bfc6e2ff 0%, #053e64ff 100%);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .form-control-custom {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 15px;
        }
        
        .input-group-text {
            border: 2px solid #e9ecef;
            border-right: none;
            background: #f8f9fa;
        }
        
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
    </style>

</head>
<body class="gradient-bg">

    <div id="loadingSpinner" class="spinner-wrapper" style="display: none;">
        <div class="spinner"></div>
        <p class="mt-3 text-muted">Traitement en cours...</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="enhanced-card fade-in">
                    <div class="card-body p-4 p-md-5">
    
                        <div class="text-center mb-5">
                            <div class="icon-wrapper mb-3">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h2 class="fw-bold">Inscription SecureAuth</h2>
                            <p class="text-muted">Créez votre compte sécurisé</p>
                        </div>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger alert-custom mb-4">
                            <?php echo $error; ?>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" id="registerForm" novalidate>
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Nom d'utilisateur</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control form-control-custom" 
                                           name="username" 
                                           placeholder="Choisissez un nom d'utilisateur" 
                                           required 
                                           value="<?php echo htmlspecialchars($username); ?>"
                                           minlength="3"
                                           maxlength="50">
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i> 3 à 50 caractères (lettres, chiffres, underscore)
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Adresse email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control form-control-custom" 
                                           name="email" 
                                           placeholder="votre@email.com" 
                                           required 
                                           value="<?php echo htmlspecialchars($email); ?>">
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i> Nous enverrons un code de vérification à cette adresse
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control form-control-custom" 
                                           name="password" 
                                           id="password"
                                           placeholder="Créez un mot de passe sécurisé" 
                                           required
                                           minlength="8">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength mt-2">
                                    <div class="strength-bar">
                                        <div class="strength-fill" id="strengthFill" style="width: 0%;"></div>
                                    </div>
                                    <small class="d-block mt-1" id="strengthText">Force du mot de passe</small>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-shield-alt me-1"></i> Minimum 8 caractères avec majuscule, minuscule, chiffre et symbole
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control form-control-custom" 
                                           name="confirm_password" 
                                           id="confirm_password"
                                           placeholder="Retapez votre mot de passe" 
                                           required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text" id="passwordMatch"></div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        J'accepte les 
                                        <a href="#" class="text-decoration-none fw-semibold">conditions d'utilisation</a> 
                                        et la 
                                        <a href="#" class="text-decoration-none fw-semibold">politique de confidentialité</a>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="d-grid mb-4">
                                <button type="submit" name="register" class="btn btn-custom btn-lg" id="submitBtn">
                                    <i class="fas fa-user-plus me-2"></i>Créer mon compte
                                </button>
                            </div>
                            
                            <div class="text-center mb-4">
                                <div class="d-inline-flex align-items-center text-muted">
                                    <hr class="flex-grow-1">
                                    <span class="px-3">Déjà inscrit ?</span>
                                    <hr class="flex-grow-1">
                                </div>
                            </div>
                            
                            <div class="text-center">
                                <a href="login.php" class="btn btn-outline-primary btn-lg w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="index.php" class="text-white text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    
    <script>
    
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            if (password.type === 'password') {
                password.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                password.type = 'password';
                icon.className = 'fas fa-eye';
            }
        });
        
        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const confirmPassword = document.getElementById('confirm_password');
            const icon = this.querySelector('i');
            if (confirmPassword.type === 'password') {
                confirmPassword.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                confirmPassword.type = 'password';
                icon.className = 'fas fa-eye';
            }
        });
        
        function calculatePasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (password.length >= 12) strength += 10;
            
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[a-z]/.test(password)) strength += 10;
            if (/[0-9]/.test(password)) strength += 25;
            if (/[^A-Za-z0-9]/.test(password)) strength += 15;
            
            return Math.min(strength, 100);
        }
        
        function updatePasswordStrength() {
            const password = document.getElementById('password').value;
            const strength = calculatePasswordStrength(password);
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            let color = '#dc3545';
            let text = 'Très faible';
            
            if (strength >= 25) {
                color = '#ffc107';
                text = 'Faible';
            }
            if (strength >= 50) {
                color = '#17a2b8';
                text = 'Moyen';
            }
            if (strength >= 75) {
                color = '#28a745';
                text = 'Fort';
            }
            if (strength >= 90) {
                color = '#20c997';
                text = 'Très fort';
            }
            
            strengthFill.style.width = strength + '%';
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        }
        
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchText = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchText.textContent = '';
                matchText.className = 'form-text';
                return;
            }
            
            if (password === confirmPassword) {
                matchText.innerHTML = '<i class="fas fa-check text-success me-1"></i>Les mots de passe correspondent';
                matchText.className = 'form-text text-success';
            } else {
                matchText.innerHTML = '<i class="fas fa-times text-danger me-1"></i>Les mots de passe ne correspondent pas';
                matchText.className = 'form-text text-danger';
            }
        }
        
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const terms = document.getElementById('terms').checked;
            
            let isValid = true;
            let errorMessage = '';
            
            const strength = calculatePasswordStrength(password);
            if (strength < 50) {
                isValid = false;
                errorMessage = 'Votre mot de passe est trop faible. Veuillez le renforcer.';
            }
            
            if (password !== confirmPassword) {
                isValid = false;
                errorMessage = 'Les mots de passe ne correspondent pas.';
            }
            
            if (!terms) {
                isValid = false;
                errorMessage = 'Vous devez accepter les conditions d\'utilisation.';
            }
            
            if (!isValid) {
                e.preventDefault();
                alert(errorMessage);
                return false;
            }
            
            document.getElementById('loadingSpinner').style.display = 'flex';
            return true;
        });
        
        document.getElementById('password').addEventListener('input', function() {
            updatePasswordStrength();
            checkPasswordMatch();
        });
        
        document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);
        
        document.querySelector('[name="username"]').focus();
    </script>
</body>
</html>