<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

if (isset($_SESSION['user_id']) && isset($_SESSION['verified']) && $_SESSION['verified'] == 1) {

    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
        header("Location: index.php");
        exit();
    } else {
        header("Location: dashboard.php");
        exit();
    }
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
    
        $stmt = $pdo->prepare("SELECT id, username, email, password, verified, is_admin FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
    
            if (password_verify($password, $user['password'])) {
    
                if ($user['verified'] == 1) {
    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['verified'] = $user['verified'];
                    $_SESSION['is_admin'] = $user['is_admin'];
                    
                    try {
                        $updateStmt = $pdo->prepare("
                            UPDATE users 
                            SET last_login = NOW()
                            WHERE id = ?
                        ");
                        $updateStmt->execute([$user['id']]);
                    } catch (PDOException $e) {
                    
                        error_log("Erreur update last_login: " . $e->getMessage());
                    }
                    
                    if ($user['is_admin'] == 1) {
                        header("Location: index.php");
                    } else {
                        header("Location: dashboard.php");
                    }
                    exit();
                } else {
                    $error = "Compte non vérifié. Vérifiez votre email.";
                }
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | SecureAuth</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    
</head>
<body class="gradient-bg">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="enhanced-card fade-in">
                    <div class="card-body p-4 p-md-5">
    
                        <div class="text-center mb-5">
                            <div class="icon-wrapper mb-3">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <h2 class="fw-bold">Connexion SecureAuth</h2>
                            <p class="text-muted">Accédez à votre compte sécurisé</p>
                        </div>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger alert-custom mb-4">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                        <?php endif; ?>
                        
    
                        <form method="POST" action="" id="loginForm">
    
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Adresse email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control form-control-custom" 
                                           name="email" 
                                           id="email"
                                           placeholder="votre@email.com" 
                                           required 
                                           value="<?php echo htmlspecialchars($email); ?>"
                                           autocomplete="email">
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
                                           placeholder="Votre mot de passe" 
                                           required
                                           autocomplete="current-password">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">
                                        Se souvenir de moi
                                    </label>
                                </div>
                                <a href="forgot_password.php" class="text-decoration-none">
                                    Mot de passe oublié ?
                                </a>
                            </div>
                            
                            <div class="d-grid mb-4">
                                <button type="submit" name="login" class="btn btn-custom btn-lg" id="loginBtn">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </button>
                            </div>
                            
                            <div class="text-center mb-4">
                                <div class="d-inline-flex align-items-center text-muted">
                                    <hr class="flex-grow-1">
                                    <span class="px-3">Pas encore de compte ?</span>
                                    <hr class="flex-grow-1">
                                </div>
                            </div>
                            
                            <div class="text-center mb-4">
                                <a href="register.php" class="btn btn-outline-primary btn-lg w-100">
                                    <i class="fas fa-user-plus me-2"></i>S'inscrire
                                </a>
                            </div>
                            
                            <div class="text-center">
                                <a href="index.php" class="text-decoration-none">
                                    <i class="fas fa-home me-1"></i>Retour à l'accueil
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>