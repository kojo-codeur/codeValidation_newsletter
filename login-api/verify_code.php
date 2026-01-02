<?php
require_once 'includes/config.php';

$error = '';
$success = '';

if (isset($_GET['email'])) {
    $email = urldecode(cleanInput($_GET['email']));
    $_SESSION['temp_email'] = $email;
} elseif (isset($_SESSION['temp_email'])) {
    $email = $_SESSION['temp_email'];
} else {
    header("Location: register.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['verify'])) {
        $code = cleanInput($_POST['code'] ?? '');
        
        if (empty($code)) {
            $error = 'Veuillez entrer le code de vérification.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user) {

                    if ($user['verified'] == 1) {
                        $error = 'Compte déjà vérifié !';
                    } 

                    elseif ($user['verification_code'] === $code) {

                        $updateStmt = $pdo->prepare("
                            UPDATE users 
                            SET verified = 1, 
                                verification_code = NULL, 
                                email_verified_at = NOW()
                            WHERE id = ?
                        ");
                        
                        if ($updateStmt->execute([$user['id']])) {
                            $success = 'Compte vérifié avec succès !';
                            
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['email'] = $user['email'];
                            $_SESSION['verified'] = 1;
                            
                            header("refresh:2;url=index.php");
                        } else {
                            $error = 'Erreur lors de l\'activation.';
                        }
                    } else {
                        $error = 'Code incorrect.';
                    }
                } else {
                    $error = 'Aucun compte trouvé.';
                }
            } catch (Exception $e) {
                $error = 'Erreur système.';
            }
        }
    }
    
    if (isset($_POST['resend'])) {
        try {

            $stmt = $pdo->prepare("SELECT verification_code FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && $user['verification_code']) {

                require_once 'includes/mailer.php';
                $mailer = new Mailer();
                $email_sent = $mailer->sendVerificationEmail($email, $user['verification_code']);
                
                if ($email_sent) {
                    $success = 'Un nouveau code a été envoyé.';
                } else {
                    $error = 'Échec d\'envoi du code.';
                }
            }
        } catch (Exception $e) {
            $error = 'Erreur lors du renvoi.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification | SecureAuth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .verification-container {
            max-width: 500px;
            margin: 100px auto;
        }
        .verification-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #4361ee, #7209b7);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .card-body {
            padding: 30px;
        }
        .code-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .code-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
            border: 2px solid #dee2e6;
            border-radius: 10px;
        }
        .btn-verify {
            background: linear-gradient(135deg, #4361ee, #7209b7);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="verification-container">
            <div class="verification-card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-envelope me-2"></i>Vérification du compte</h4>
                </div>
                
                <div class="card-body">
                    <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!$success): ?>
                    <p class="text-center mb-3">Code envoyé à : <strong><?php echo htmlspecialchars($email); ?></strong></p>
                    
                    <form method="POST" action="">
                        <div class="text-center mb-3">
                            <label class="form-label">Code à 6 chiffres :</label>
                            <div class="code-inputs">
                                <?php for($i = 1; $i <= 6; $i++): ?>
                                <input type="text" 
                                       class="form-control code-input text-center" 
                                       name="code<?php echo $i; ?>"
                                       maxlength="1" 
                                       oninput="moveToNext(this, <?php echo $i; ?>)"
                                       onkeydown="handleKeyDown(event, <?php echo $i; ?>)"
                                       autocomplete="off">
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="code" id="fullCode">
                        </div>
                        
                        <button type="submit" name="verify" class="btn btn-verify">
                            <i class="fas fa-check-circle me-2"></i>Vérifier
                        </button>
                    </form>
                    
                    <form method="POST" action="" class="mt-3">
                        <button type="submit" name="resend" class="btn btn-outline-primary w-100">
                            <i class="fas fa-redo me-2"></i>Renvoyer le code
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="login.php" class="text-decoration-none me-3">Connexion</a>
                        <a href="register.php" class="text-decoration-none me-3">Inscription</a>
                        <a href="index.php" class="text-decoration-none">Accueil</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>

        function moveToNext(input, index) {
        
            input.value = input.value.replace(/[^0-9]/g, '');
            
        
            if (input.value.length === 1 && index < 6) {
                const nextInput = document.querySelector(`input[name="code${index + 1}"]`);
                if (nextInput) nextInput.focus();
            }
            
        
            updateFullCode();
        }
        
        function handleKeyDown(event, index) {
        
            if (event.key === 'Backspace' && !event.target.value && index > 1) {
                const prevInput = document.querySelector(`input[name="code${index - 1}"]`);
                if (prevInput) {
                    prevInput.value = '';
                    prevInput.focus();
                }
            }
        }
        
        function updateFullCode() {
            let code = '';
            for (let i = 1; i <= 6; i++) {
                const input = document.querySelector(`input[name="code${i}"]`);
                if (input) code += input.value;
            }
            document.getElementById('fullCode').value = code;
        }
        
        
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.querySelector('input[name="code1"]');
            if (firstInput) firstInput.focus();
            
        
            const inputs = document.querySelectorAll('.code-input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const code = document.getElementById('fullCode').value;
                    if (code.length === 6) {
        
                        setTimeout(() => {
                            document.querySelector('button[name="verify"]').click();
                        }, 500);
                    }
                });
            });
        });
    </script>
</body>
</html>