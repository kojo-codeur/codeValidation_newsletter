<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = trim($_POST['username']);
        $newsletter = isset($_POST['newsletter']) ? 1 : 0;
        
        if (!empty($username)) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET username = ?, newsletter_subscribed = ? WHERE id = ?");
                $stmt->execute([$username, $newsletter, $user['id']]);
                
                $user['username'] = $username;
                $user['newsletter_subscribed'] = $newsletter;
                $_SESSION['username'] = $username;
                
                $_SESSION['success'] = "Profil mis à jour avec succès !";
                header("Location: profile.php");
                exit();
                
            } catch (PDOException $e) {
                $_SESSION['error'] = "Erreur : " . $e->getMessage();
                header("Location: profile.php");
                exit();
            }
        }
    }
    
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (password_verify($current_password, $user['password'])) {
            if ($new_password == $confirm_password) {
                if (strlen($new_password) >= 8) {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $user['id']]);
                    
                    $_SESSION['success'] = "Mot de passe changé avec succès !";
                    header("Location: profile.php");
                    exit();
                } else {
                    $_SESSION['error'] = "Le mot de passe doit contenir au moins 8 caractères";
                    header("Location: profile.php");
                    exit();
                }
            } else {
                $_SESSION['error'] = "Les mots de passe ne correspondent pas";
                header("Location: profile.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Mot de passe actuel incorrect";
            header("Location: profile.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - SecureAuth</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            padding: 30px;
            margin-top: 30px;
        }
        
        .avatar-circle {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #4361ee, #7209b7);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0 auto 20px;
        }
        
        .nav-tabs .nav-link {
            color: #666;
            border: none;
            padding: 10px 20px;
        }
        
        .nav-tabs .nav-link.active {
            color: #4361ee;
            border-bottom: 3px solid #4361ee;
            background: none;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
        }
        
        .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4361ee, #7209b7);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .info-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #333;
            font-weight: 500;
        }
        
        .password-strength {
            height: 5px;
            background: #e9ecef;
            border-radius: 3px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .password-strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-shield-alt text-primary me-2"></i>SecureAuth
            </a>
            
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">
                            <i class="fas fa-user me-1"></i>Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="profile-card">
                    <div class="text-center mb-4">
                        <div class="avatar-circle">
                            <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
                        </div>
                        <h3 class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></h3>
                        <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <ul class="nav nav-tabs justify-content-center mb-4" id="profileTab">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#info">
                                <i class="fas fa-user me-1"></i>Informations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#edit">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#password">
                                <i class="fas fa-key me-1"></i>Mot de passe
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="info">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-label">Nom d'utilisateur</div>
                                        <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Email</div>
                                        <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-label">Date d'inscription</div>
                                        <div class="info-value"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Newsletter</div>
                                        <div class="info-value">
                                            <?php if ($user['newsletter_subscribed'] ?? 0): ?>
                                                <span class="badge bg-success">Abonné</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Non abonné</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Statut du compte</div>
                                        <div class="info-value">
                                            <span class="badge bg-primary">Actif</span>
                                            <?php if ($user['verified']): ?>
                                                <span class="badge bg-success ms-1">Vérifié</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="edit">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Nom d'utilisateur</label>
                                    <input type="text" 
                                           class="form-control" 
                                           name="username" 
                                           value="<?php echo htmlspecialchars($user['username']); ?>"
                                           required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>"
                                           disabled>
                                    <small class="text-muted">L'email ne peut pas être modifié</small>
                                </div>
                                
                                <div class="form-check mb-4">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="newsletter" 
                                           id="newsletter"
                                           <?php echo ($user['newsletter_subscribed'] ?? 0) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="newsletter">
                                        S'abonner à la newsletter
                                    </label>
                                </div>
                                
                                <button type="submit" name="update_profile" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Enregistrer
                                </button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="password">
                            <form method="POST" action="" id="passwordForm">
                                <div class="mb-3">
                                    <label class="form-label">Mot de passe actuel</label>
                                    <input type="password" 
                                           class="form-control" 
                                           name="current_password" 
                                           required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Nouveau mot de passe</label>
                                    <input type="password" 
                                           class="form-control" 
                                           name="new_password" 
                                           id="newPassword"
                                           required
                                           minlength="8">
                                    <div class="password-strength">
                                        <div class="password-strength-fill" id="passwordStrength"></div>
                                    </div>
                                    <small class="text-muted" id="passwordHint">Minimum 8 caractères</small>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">Confirmer le mot de passe</label>
                                    <input type="password" 
                                           class="form-control" 
                                           name="confirm_password" 
                                           id="confirmPassword"
                                           required>
                                    <small class="text-danger" id="passwordMatch"></small>
                                </div>
                                
                                <button type="submit" name="change_password" class="btn btn-primary">
                                    <i class="fas fa-key me-1"></i>Changer le mot de passe
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const newPassword = document.getElementById('newPassword');
            const confirmPassword = document.getElementById('confirmPassword');
            const strengthBar = document.getElementById('passwordStrength');
            const passwordHint = document.getElementById('passwordHint');
            const passwordMatch = document.getElementById('passwordMatch');
            
            newPassword?.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 8) strength += 25;
                if (/[A-Z]/.test(password)) strength += 25;
                if (/[0-9]/.test(password)) strength += 25;
                if (/[^A-Za-z0-9]/.test(password)) strength += 25;
                
                strengthBar.style.width = strength + '%';
                
                if (strength < 25) {
                    strengthBar.style.background = '#dc3545';
                    passwordHint.textContent = 'Très faible';
                } else if (strength < 50) {
                    strengthBar.style.background = '#ffc107';
                    passwordHint.textContent = 'Faible';
                } else if (strength < 75) {
                    strengthBar.style.background = '#17a2b8';
                    passwordHint.textContent = 'Moyen';
                } else {
                    strengthBar.style.background = '#28a745';
                    passwordHint.textContent = 'Fort';
                }
            });
            
            confirmPassword?.addEventListener('input', function() {
                const newPass = newPassword.value;
                const confirmPass = this.value;
                
                if (confirmPass === '') {
                    passwordMatch.textContent = '';
                } else if (newPass === confirmPass) {
                    passwordMatch.textContent = ' Les mots de passe correspondent';
                    passwordMatch.className = 'text-success';
                } else {
                    passwordMatch.textContent = ' Les mots de passe ne correspondent pas';
                    passwordMatch.className = 'text-danger';
                }
            });
            
            document.getElementById('passwordForm')?.addEventListener('submit', function(e) {
                if (!confirm('Êtes-vous sûr de vouloir changer votre mot de passe ?')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
</body>
</html>
