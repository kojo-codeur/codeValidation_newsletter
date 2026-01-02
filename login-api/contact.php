<?php
require_once 'includes/config.php';
require_once 'includes/mailer.php';

$available_languages = ['fr', 'en', 'es'];
$default_language = 'fr';
$current_language = $default_language;

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_languages)) {
    $current_language = $_GET['lang'];
    $_SESSION['language'] = $current_language;
} elseif (isset($_SESSION['language'])) {
    $current_language = $_SESSION['language'];
}

$name = $email = $subject = $message = '';
$errors = [];
$success = false;
$message_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name)) {
        $errors['name'] = 'Le nom est requis';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Le nom doit contenir au moins 2 caractères';
    } elseif (strlen($name) > 100) {
        $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères';
    }
    
    if (empty($email)) {
        $errors['email'] = 'L\'email est requis';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'L\'email n\'est pas valide';
    } elseif (strlen($email) > 150) {
        $errors['email'] = 'L\'email ne doit pas dépasser 150 caractères';
    }
    
    if (empty($subject)) {
        $errors['subject'] = 'Le sujet est requis';
    } elseif (strlen($subject) < 5) {
        $errors['subject'] = 'Le sujet doit contenir au moins 5 caractères';
    } elseif (strlen($subject) > 200) {
        $errors['subject'] = 'Le sujet ne doit pas dépasser 200 caractères';
    }
    
    if (empty($message)) {
        $errors['message'] = 'Le message est requis';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Le message doit contenir au moins 10 caractères';
    } elseif (strlen($message) > 2000) {
        $errors['message'] = 'Le message ne doit pas dépasser 2000 caractères';
    }
    
    if (empty($errors)) {
        try {

            $stmt = $pdo->prepare("
                INSERT INTO contact_messages 
                (name, email, subject, message, ip_address, user_agent, user_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $name,
                $email,
                $subject,
                $message,
                $_SERVER['REMOTE_ADDR'],
                $_SERVER['HTTP_USER_AGENT'],
                $_SESSION['user_id'] ?? null
            ]);
            
            $message_id = $pdo->lastInsertId();
            
            // ==================== CORRECTION ICI ====================
            $mailer = new Mailer();
            
            $team_subject = "[CONTACT] " . $subject . " - Réf: CONTACT-" . $message_id;
            $team_message = "
                <h2 style='color: #333;'>📨 NOUVEAU MESSAGE DE CONTACT</h2>
                
                <div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;'>
                    <p><strong>👤 Expéditeur:</strong> " . htmlspecialchars($name) . "</p>
                    <p><strong>📧 Email:</strong> " . htmlspecialchars($email) . "</p>
                    <p><strong>📋 Sujet:</strong> " . htmlspecialchars($subject) . "</p>
                    <p><strong>⏰ Date:</strong> " . date('d/m/Y H:i:s') . "</p>
                    <p><strong>🖥️ IP:</strong> " . $_SERVER['REMOTE_ADDR'] . "</p>
                    <p><strong>🆔 Référence:</strong> CONTACT-" . $message_id . "</p>
                </div>
                
                <div style='background: white; padding: 20px; border-left: 4px solid #667eea; margin: 20px 0;'>
                    <h3 style='color: #333;'>📝 Message reçu:</h3>
                    <p>" . nl2br(htmlspecialchars($message)) . "</p>
                </div>
                
                <div style='background: #e8f4fd; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <p><strong>⚠️ Action requise:</strong> Merci de répondre à cet email dans les 24-48h.</p>
                    <p><strong>📧 Répondre à:</strong> " . htmlspecialchars($email) . "</p>
                </div>
                
                <div style='margin-top: 30px; padding: 10px; background: #f0f0f0; border-radius: 5px; font-size: 12px;'>
                    <p><strong>📝 Informations techniques:</strong></p>
                    <p><strong>User-Agent:</strong> " . htmlspecialchars($_SERVER['HTTP_USER_AGENT']) . "</p>
                    <p><strong>Session ID:</strong> " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Non connecté') . "</p>
                </div>
                
                <p style='color: #666; font-size: 12px; margin-top: 30px;'>
                    Cet email a été envoyé automatiquement depuis le formulaire de contact de SecureAuth.
                    Ne pas répondre directement à cet email automatisé.
                </p>
            ";
            
            // Email de l'équipe (à configurer dans config.php ou ici)
            $team_email = defined('TEAM_EMAIL') ? TEAM_EMAIL : "contact@secureauth.com";
            $team_email_sent = $mailer->sendCustomEmail($team_email, $team_subject, $team_message);
            
            // 2. Email de CONFIRMATION AU VISITEUR (sans son message complet)
            $visitor_subject = "Confirmation de votre message - SecureAuth";
            $visitor_message = "
                <div style='text-align: center; margin-bottom: 30px;'>
                    <div style='color: #2ecc71; font-size: 48px; margin: 20px 0;'>✅</div>
                    <h1 style='color: #2ecc71;'>Message reçu !</h1>
                </div>
                
                <p>Bonjour <strong>" . htmlspecialchars($name) . "</strong>,</p>
                
                <p>Nous avons bien reçu votre message via notre formulaire de contact.</p>
                
                <div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;'>
                    <p><strong>📋 Sujet de votre demande:</strong> " . htmlspecialchars($subject) . "</p>
                    <p><strong>📅 Date d'envoi:</strong> " . date('d/m/Y à H:i') . "</p>
                    <p><strong>🆔 Numéro de référence:</strong> <code>CONTACT-" . $message_id . "</code></p>
                </div>
                
                <div style='background: #e8f4fd; padding: 15px; border-left: 4px solid #3498db; border-radius: 5px; margin: 20px 0;'>
                    <h4 style='color: #333; margin-top: 0;'>⏳ Délai de traitement</h4>
                    <p>Notre équipe examine votre demande et vous répondra dans un délai de <strong>24 à 48 heures</strong>.</p>
                </div>
                
                <div style='background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; border-radius: 5px; margin: 20px 0;'>
                    <h4 style='color: #333; margin-top: 0;'>📞 Assistance urgente</h4>
                    <p>Si votre demande nécessite une réponse immédiate, vous pouvez nous contacter directement :</p>
                    <ul>
                        <li><strong>☎️ Téléphone:</strong> +1 234 567 890 (24h/24, 7j/7)</li>
                        <li><strong>📧 Email direct:</strong> urgent@secureauth.com</li>
                    </ul>
                </div>
                
                <div style='margin-top: 30px; padding: 15px; background: #f9f9f9; border-radius: 5px;'>
                    <p><strong>💡 Conseils pour une réponse plus rapide :</strong></p>
                    <ul style='margin-bottom: 0;'>
                        <li>Gardez votre numéro de référence <strong>CONTACT-" . $message_id . "</strong></li>
                        <li>Utilisez le même email pour toutes les communications</li>
                        <li>Consultez notre <a href='faq.php' style='color: #4361ee;'>FAQ</a> pour des réponses rapides</li>
                    </ul>
                </div>
                
                <p style='margin-top: 30px;'>Cordialement,<br><strong>L'équipe SecureAuth</strong></p>
                
                <div style='text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee;'>
                    <p style='color: #666; font-size: 12px;'>
                        Cet email est une confirmation automatique.<br>
                        <strong>Veuillez ne pas répondre à ce message.</strong><br>
                        Pour toute question, utilisez le numéro de référence ci-dessus.
                    </p>
                </div>
            ";
            
            $visitor_email_sent = $mailer->sendCustomEmail($email, $visitor_subject, $visitor_message);
            // ==================== FIN CORRECTION ====================
            
            // Log système
            if (isset($_SESSION['user_id'])) {
                $log_stmt = $pdo->prepare("
                    INSERT INTO system_logs 
                    (action, description, user_id, ip_address, user_agent) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $log_stmt->execute([
                    'contact_form',
                    'Formulaire de contact soumis - Référence: CONTACT-' . $message_id . 
                    ' - Emails: ' . ($team_email_sent ? 'Équipe ' : 'Équipe ') . 
                    ' / ' . ($visitor_email_sent ? 'Visiteur ' : 'Visiteur '),
                    $_SESSION['user_id'],
                    $_SERVER['REMOTE_ADDR'],
                    $_SERVER['HTTP_USER_AGENT']
                ]);
            }
            
            $success = true;
            
            $name = $email = $subject = $message = '';
            
        } catch (PDOException $e) {
            $errors['database'] = 'Une erreur est survenue lors de l\'enregistrement. Veuillez réessayer plus tard.';
            error_log("Contact form error: " . $e->getMessage());
        } catch (Exception $e) {
            $errors['email'] = 'L\'envoi des emails a échoué, mais votre message a été enregistré.';
            error_log("Email error in contact form: " . $e->getMessage());
        }
    }
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE verified = 1");
    $verified_users = $stmt->fetchColumn();
} catch (PDOException $e) {
    $verified_users = 158; 
    error_log("Error fetching verified users: " . $e->getMessage());
}
?>



<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - SecureAuth</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #4a6bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --gradient: linear-gradient(135deg, #bfc6e2ff 0%, #053e64ff 100%);
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
        }
        
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .text-gradient {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-gradient {
            background: var(--gradient);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }
        
        .contact-hero {
            background: var(--gradient);
            color: white;
            padding: 100px 0 60px;
            position: relative;
            overflow: hidden;
        }
        
        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            opacity: 0.1;
        }
        
        .contact-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
            transition: transform 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .info-card {
            background: white;
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.1);
            padding: 25px;
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(74, 107, 255, 0.1);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(74, 107, 255, 0.25);
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid #28a745;
            color: #155724;
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid #dc3545;
            color: #721c24;
        }
        
        .email-confirmation {
            background: linear-gradient(135deg, #e8f4fd, #d1ecf1);
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        @media (max-width: 768px) {
            .contact-card {
                padding: 20px;
            }
            
            .contact-hero {
                padding: 80px 0 40px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-shield-alt fa-2x text-gradient me-2"></i>
                <span class="fw-bold fs-4">SecureAuth</span>
            </a>
            
            <div class="language-selector me-3">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-globe me-1"></i><?php echo strtoupper($current_language); ?>
                </button>
                <ul class="dropdown-menu">
                    <?php foreach ($available_languages as $lang): ?>
                        <li><a class="dropdown-item" href="?lang=<?php echo $lang; ?>"><?php echo strtoupper($lang); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="features.php">
                            <i class="fas fa-star me-1"></i>Fonctionnalités
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pricing.php">
                            <i class="fas fa-tag me-1"></i>Tarifs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">
                            <i class="fas fa-envelope me-1"></i>Contact
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-1"></i>Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profil</a></li>
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                    <li><a class="dropdown-item" href="admin/"><i class="fas fa-crown me-2"></i>Admin</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-gradient btn-sm text-white px-3 ms-2" href="register.php">
                                <i class="fas fa-user-plus me-1"></i>S'inscrire
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="contact-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Contactez-nous</h1>
                    <p class="lead mb-4">Notre équipe est là pour répondre à toutes vos questions sur la sécurité et l'authentification.</p>
                    <div class="d-flex align-items-center">
                        <div class="me-4">
                            <i class="fas fa-users fa-2x opacity-75"></i>
                        </div>
                        <div>
                            <h3 class="mb-0"><?php echo $verified_users; ?>+</h3>
                            <p class="mb-0 opacity-75">Clients satisfaits</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-card">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-headset fa-2x"></i>
                        </div>
                        <h3 class="text-center mb-4">Support 24/7</h3>
                        <p class="text-center text-muted">Notre équipe de support est disponible 24h/24 et 7j/7 pour vous assister.</p>
                        <div class="text-center">
                            <a href="#contact-form" class="btn btn-gradient btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer un message
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="contact-form">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-card">
                        <h2 class="text-center mb-4">Envoyez-nous un message</h2>
                        <p class="text-center text-muted mb-5">Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success animate__animated animate__fadeIn">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle fa-2x me-3"></i>
                                    <div>
                                        <h4 class="alert-heading">Message envoyé avec succès !</h4>
                                        <p class="mb-1">Nous avons bien reçu votre message. Notre équipe vous répondra dans un délai de 24 à 48 heures.</p>
                                        <div class="email-confirmation mt-3">
                                            <i class="fas fa-envelope me-2"></i>
                                            <strong>Email envoyé :</strong> Un email de confirmation a été envoyé à <strong><?php echo htmlspecialchars($email); ?></strong>
                                        </div>
                                        <p class="mt-3 mb-0"><small>Numéro de référence : <strong>CONTACT-<?php echo $message_id ?? 'N/A'; ?></strong></small></p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($errors['database'])): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo $errors['database']; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($errors['email'])): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo $errors['email']; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="fas fa-user me-2 text-gradient"></i>Nom complet *
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-lg <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                           id="name" 
                                           name="name" 
                                           value="<?php echo htmlspecialchars($name); ?>"
                                           required
                                           placeholder="Votre nom et prénom">
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?php echo $errors['name']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-bold">
                                        <i class="fas fa-envelope me-2 text-gradient"></i>Adresse email *
                                    </label>
                                    <input type="email" 
                                           class="form-control form-control-lg <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                           id="email" 
                                           name="email" 
                                           value="<?php echo htmlspecialchars($email); ?>"
                                           required
                                           placeholder="votre@email.com">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?php echo $errors['email']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label fw-bold">
                                    <i class="fas fa-tag me-2 text-gradient"></i>Sujet *
                                </label>
                                <select class="form-select form-select-lg <?php echo isset($errors['subject']) ? 'is-invalid' : ''; ?>" 
                                        id="subject" 
                                        name="subject" 
                                        required>
                                    <option value="">Sélectionnez un sujet</option>
                                    <option value="Support technique" <?php echo $subject === 'Support technique' ? 'selected' : ''; ?>>Support technique</option>
                                    <option value="Question commerciale" <?php echo $subject === 'Question commerciale' ? 'selected' : ''; ?>>Question commerciale</option>
                                    <option value="Partenaire" <?php echo $subject === 'Partenaire' ? 'selected' : ''; ?>>Devenir partenaire</option>
                                    <option value="Bug/Problème" <?php echo $subject === 'Bug/Problème' ? 'selected' : ''; ?>>Signaler un bug/problème</option>
                                    <option value="Suggestion" <?php echo $subject === 'Suggestion' ? 'selected' : ''; ?>>Suggestion d'amélioration</option>
                                    <option value="Autre" <?php echo $subject === 'Autre' ? 'selected' : ''; ?>>Autre</option>
                                </select>
                                <?php if (isset($errors['subject'])): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?php echo $errors['subject']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label fw-bold">
                                    <i class="fas fa-comment-dots me-2 text-gradient"></i>Message *
                                </label>
                                <textarea class="form-control form-control-lg <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" 
                                          id="message" 
                                          name="message" 
                                          rows="6" 
                                          required
                                          placeholder="Décrivez votre demande en détail..."><?php echo htmlspecialchars($message); ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?php echo $errors['message']; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Pour les problèmes urgents, contactez-nous directement par téléphone.
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacy" name="privacy" required>
                                    <label class="form-check-label" for="privacy">
                                        J'accepte la <a href="privacy.php" target="_blank">politique de confidentialité</a> et les <a href="terms.php" target="_blank">conditions d'utilisation</a>.
                                    </label>
                                </div>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-gradient btn-lg px-5">
                                    <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Autres moyens de contact</h2>
                <p class="text-muted lead">Nous sommes également disponibles via ces canaux</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="info-card text-center">
                        <div class="contact-icon mx-auto mb-3">
                            <i class="fas fa-phone fa-lg"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Téléphone</h4>
                        <p class="text-muted mb-3">Appelez-nous pour une assistance immédiate</p>
                        <a href="tel:+1234567890" class="btn btn-outline-primary">
                            <i class="fas fa-phone me-2"></i>+1 234 567 890
                        </a>
                        <p class="mt-3 small text-muted">
                            <i class="fas fa-clock me-1"></i>Disponible 24h/24, 7j/7
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="info-card text-center">
                        <div class="contact-icon mx-auto mb-3">
                            <i class="fas fa-envelope fa-lg"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Email</h4>
                        <p class="text-muted mb-3">Envoyez-nous un email pour toute question</p>
                        <a href="mailto:contact@secureauth.com" class="btn btn-outline-primary">
                            <i class="fas fa-envelope me-2"></i>contact@secureauth.com
                        </a>
                        <p class="mt-3 small text-muted">
                            <i class="fas fa-reply me-1"></i>Réponse sous 24h
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="info-card text-center">
                        <div class="contact-icon mx-auto mb-3">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Bureau</h4>
                        <p class="text-muted mb-3">Venez nous rencontrer en personne</p>
                        <address class="mb-3">
                            123 Rue de la Sécurité<br>
                            Secure Ville<br>
                        </address>
                        <a href="https://maps.google.com" target="_blank" class="btn btn-outline-primary">
                            <i class="fas fa-directions me-2"></i>Voir sur la carte
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Questions fréquentes</h2>
                <p class="text-muted lead">Trouvez rapidement des réponses à vos questions</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    <i class="fas fa-question-circle text-gradient me-2"></i>
                                    Quel est le temps de réponse moyen ?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Notre équipe de support s'engage à répondre à toutes les demandes dans un délai de <strong>24 à 48 heures</strong>. Pour les problèmes urgents, nous vous recommandons d'utiliser notre ligne téléphonique disponible 24h/24.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    <i class="fas fa-question-circle text-gradient me-2"></i>
                                    Offrez-vous un support en plusieurs langues ?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Oui, notre équipe de support parle couramment le <strong>français, l'anglais et l'espagnol</strong>. Vous pouvez également nous contacter dans ces trois langues via le formulaire ou par téléphone.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    <i class="fas fa-question-circle text-gradient me-2"></i>
                                    Comment puis-je suivre ma demande ?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Après soumission de votre demande, vous recevrez un <strong>numéro de référence</strong> par email. Vous pouvez utiliser ce numéro pour suivre l'avancement de votre demande en nous contactant par téléphone ou en répondant à l'email de confirmation.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    <i class="fas fa-question-circle text-gradient me-2"></i>
                                    Proposez-vous des consultations gratuites ?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Oui, nous offrons des <strong>consultations gratuites de 30 minutes</strong> pour discuter de vos besoins en sécurité. Contactez-nous par téléphone pour prendre rendez-vous avec un de nos experts.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-shield-alt fa-2x text-gradient me-3"></i>
                        <div>
                            <h4 class="mb-0">SecureAuth</h4>
                            <p class="mb-0 text-muted">Sécurité et Authentification</p>
                        </div>
                    </div>
                    <p class="opacity-75">
                        La solution d'authentification la plus fiable pour protéger vos données et vos utilisateurs.
                    </p>
                    <div class="social-icons">
                        <a href="https://www.youtube.com/@kojo-codeur" class="text-white" target="_blank">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="text-white">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-white">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-white">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="mb-3">Navigation</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white opacity-75">Accueil</a></li>
                        <li class="mb-2"><a href="features.php" class="text-white opacity-75">Fonctionnalités</a></li>
                        <li class="mb-2"><a href="pricing.php" class="text-white opacity-75">Tarifs</a></li>
                        <li><a href="contact.php" class="text-white opacity-75">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-4">
                    <h5 class="mb-3">Légal</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="privacy.php" class="text-white opacity-75">Politique de confidentialité</a></li>
                        <li class="mb-2"><a href="terms.php" class="text-white opacity-75">Conditions d'utilisation</a></li>
                        <li class="mb-2"><a href="cookies.php" class="text-white opacity-75">Cookies</a></li>
                        <li><a href="gdpr.php" class="text-white opacity-75">RGPD</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-4">
                    <h5 class="mb-3">Contact</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2 text-gradient"></i>
                            <a href="mailto:contact@secureauth.com" class="text-white opacity-75">contact@secureauth.com</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2 text-gradient"></i>
                            <a href="tel:+33123456789" class="text-white opacity-75">+1 234 567 890</a>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt me-2 text-gradient"></i>
                            <span class="opacity-75">secure ville</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="opacity-25 my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 opacity-75">
                        &copy; <?php echo date('Y'); ?> SecureAuth. Tous droits réservés.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-heart text-danger"></i> 
                        Made with passion for kojo-codeur
                    </p>
                </div>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validation en temps réel
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, textarea, select');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });
                
                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid')) {
                        validateField(this);
                    }
                });
            });
            
            function validateField(field) {
                const value = field.value.trim();
                let isValid = true;
                let errorMessage = '';
                
                switch (field.id) {
                    case 'name':
                        if (value.length < 2) {
                            isValid = false;
                            errorMessage = 'Le nom doit contenir au moins 2 caractères';
                        } else if (value.length > 100) {
                            isValid = false;
                            errorMessage = 'Le nom ne doit pas dépasser 100 caractères';
                        }
                        break;
                        
                    case 'email':
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(value)) {
                            isValid = false;
                            errorMessage = 'L\'email n\'est pas valide';
                        } else if (value.length > 150) {
                            isValid = false;
                            errorMessage = 'L\'email ne doit pas dépasser 150 caractères';
                        }
                        break;
                        
                    case 'subject':
                        if (value === '') {
                            isValid = false;
                            errorMessage = 'Veuillez sélectionner un sujet';
                        }
                        break;
                        
                    case 'message':
                        if (value.length < 10) {
                            isValid = false;
                            errorMessage = 'Le message doit contenir au moins 10 caractères';
                        } else if (value.length > 2000) {
                            isValid = false;
                            errorMessage = 'Le message ne doit pas dépasser 2000 caractères';
                        }
                        break;
                }
                
                if (field.required && value === '') {
                    isValid = false;
                    errorMessage = 'Ce champ est requis';
                }
                
                const feedback = field.nextElementSibling;
                
                if (isValid) {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = '';
                    }
                } else {
                    field.classList.remove('is-valid');
                    field.classList.add('is-invalid');
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = errorMessage;
                    }
                }
            }
            
            // Scroll doux
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') return;
                    
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Textarea auto-expand
            const textarea = document.getElementById('message');
            if (textarea) {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
            }
            
            // Validation du checkbox privacy
            form.addEventListener('submit', function(e) {
                const privacyCheck = document.getElementById('privacy');
                if (!privacyCheck.checked) {
                    e.preventDefault();
                    privacyCheck.classList.add('is-invalid');
                    alert('Veuillez accepter la politique de confidentialité avant de soumettre le formulaire.');
                }
            });
        });
    </script>
</body>
</html>