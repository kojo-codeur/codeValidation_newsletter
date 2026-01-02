<?php
require_once 'includes/config.php';

$available_languages = ['fr', 'en', 'es'];
$default_language = 'fr';
$current_language = $default_language;

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_languages)) {
    $current_language = $_GET['lang'];
    $_SESSION['language'] = $current_language;
} elseif (isset($_SESSION['language'])) {
    $current_language = $_SESSION['language'];
}

$translations_file = "languages/{$current_language}.php";
if (file_exists($translations_file)) {
    $translations = require_once $translations_file;
} else {
    $translations = require_once "languages/fr.php";
}

try {

    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE verified = 1");
    $verified_users = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(last_login) = CURDATE()");
    $today_logins = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $total_users = $stmt->fetchColumn();
    
} catch (PDOException $e) {
    error_log("Erreur de base de données: " . $e->getMessage());

    $verified_users = 158;
    $today_logins = 24;
    $total_users = 203;
}


function truncateText($text, $length = 100) {
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length);
        $text = substr($text, 0, strrpos($text, ' ')) . '...';
    }
    return $text;
}

$page_title = "SecureAuth - Authentification Sécurisée Avancée";
$page_description = "Système d'authentification sécurisé avec validation email, gestion de mots de passe et tableau de bord personnalisé.";
?>

<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <title><?php echo $page_title; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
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
        }
        
        .gradient-bg {
            background: var(--gradient);
            position: relative;
            overflow: hidden;
        }
        
        .gradient-bg::before {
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
        
        .text-gradient-reverse {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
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
        
        .enhanced-card {
            background: white;
            border-radius: 15px;
            border: 1px solid rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .enhanced-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            background: var(--gradient);
            color: white;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .testimonial-card {
            background: white;
            border-radius: 15px;
            border: 1px solid rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 10px 20px rgba(74, 107, 255, 0.1);
        }
        
        .testimonial-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            background: var(--gradient);
        }
        
        .newsletter-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        footer a {
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        footer a:hover {
            color: #667eea !important;
            transform: translateX(5px);
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background: var(--gradient);
            transform: translateY(-3px);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .floating {
            animation: float 5s ease-in-out infinite;
        }
        
        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.5rem;
            }
            
            .lead {
                font-size: 1rem;
            }
        }
        
        .cookie-consent {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.9);
            color: white;
            padding: 15px 0;
            z-index: 9999;
        }
        
        .scroll-down {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-size: 24px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-10px);}
            60% {transform: translateY(-5px);}
        }
    </style>
</head>
<body>

    <div id="cookieConsent" class="cookie-consent" style="display: none;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 mb-3 mb-md-0">
                    <p class="mb-0">Nous utilisons des cookies pour améliorer votre expérience. En continuant, vous acceptez notre utilisation des cookies.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-sm btn-outline-light me-2" id="cookieReject">Refuser</button>
                    <button class="btn btn-sm btn-gradient" id="cookieAccept">Accepter</button>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-custom fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-shield-alt fa-2x text-gradient me-2"></i>
                <span class="fw-bold fs-4">SecureAuth</span>
                <span class="badge bg-success ms-2">v2.0</span>
            </a>
            
            <div class="language-selector me-3">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-globe me-1"></i><?php echo strtoupper($current_language); ?>
                </button>
                <ul class="dropdown-menu">
                    <?php foreach ($available_languages as $lang): ?>
                        <li><a class="dropdown-item" href="?lang=<?php echo $lang; ?>">
                            <?php echo strtoupper($lang); ?>
                        </a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="features.php">
                            <i class="fas fa-star me-1"></i>Fonctionnalités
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

    <section class="gradient-bg py-5 text-white position-relative overflow-hidden" style="padding-top: 100px !important;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">
                        Authentification <span class="text-gradient-reverse">Sécurisée</span>
                    </h1>
                    <p class="lead mb-4 animate__animated animate__fadeInUp">
                        Protégez vos comptes avec notre système d'authentification avancé. 
                        Validation par email, gestion sécurisée des mots de passe et tableau de bord personnalisé.
                    </p>
                    
                    <div class="row mb-4 animate__animated animate__fadeInUp">
                        <div class="col-4">
                            <div class="stat-card p-3 text-center rounded-3">
                                <h3 class="fw-bold mb-0"><?php echo $verified_users; ?>+</h3>
                                <small class="opacity-75">Utilisateurs vérifiés</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card p-3 text-center rounded-3">
                                <h3 class="fw-bold mb-0"><?php echo $today_logins; ?>+</h3>
                                <small class="opacity-75">Connexions aujourd'hui</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card p-3 text-center rounded-3">
                                <h3 class="fw-bold mb-0"><?php echo $total_users; ?>+</h3>
                                <small class="opacity-75">Membres total</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-3 animate__animated animate__fadeInUp">
                        <a href="register.php" class="btn btn-light btn-lg px-4 shadow">
                            <i class="fas fa-rocket me-2"></i>Commencer gratuitement
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-play-circle me-2"></i>Voir la démo
                        </a>
                    </div>
                    
                    <div class="trust-badges mt-4">
                        <small class="opacity-75 me-3">
                            <i class="fas fa-check-circle text-success me-1"></i>SSL Sécurisé
                        </small>
                        <small class="opacity-75 me-3">
                            <i class="fas fa-shield-alt text-primary me-1"></i>GDPR Compliant
                        </small>
                        <small class="opacity-75">
                            <i class="fas fa-lock text-warning me-1"></i>Encryption AES-256
                        </small>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="text-center position-relative">
                        <div class="floating">
                            <i class="fas fa-lock fa-10x opacity-75"></i>
                        </div>
                        <div class="position-absolute top-0 start-0 bg-success rounded-circle p-3 shadow">
                            <i class="fas fa-check fa-2x text-white"></i>
                        </div>
                        <div class="position-absolute top-0 end-0 bg-primary rounded-circle p-3 shadow">
                            <i class="fas fa-shield-alt fa-2x text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <a href="#features" class="scroll-down">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <section class="py-5 bg-light" id="features">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Fonctionnalités <span class="text-gradient">Principales</span></h2>
                <p class="text-muted lead">Découvrez pourquoi SecureAuth est la solution d'authentification la plus fiable</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="enhanced-card text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Validation par Email</h4>
                        <p class="text-muted mb-4">Code de vérification à 6 chiffres envoyé par email pour sécuriser votre inscription.</p>
                        <ul class="list-unstyled text-start ps-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Double authentification</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Protection anti-spam</li>
                            <li><i class="fas fa-check text-success me-2"></i>Notifications instantanées</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="enhanced-card text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-key fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Gestion des Mots de Passe</h4>
                        <p class="text-muted mb-4">Réinitialisation sécurisée avec tokens temporaires et emails de confirmation.</p>
                        <ul class="list-unstyled text-start ps-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Chiffrement AES-256</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Tokens temporaires</li>
                            <li><i class="fas fa-check text-success me-2"></i>Historique des changements</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="enhanced-card text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-tachometer-alt fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Tableau de Bord</h4>
                        <p class="text-muted mb-4">Interface utilisateur intuitive pour gérer votre compte et vos préférences.</p>
                        <ul class="list-unstyled text-start ps-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Statistiques en temps réel</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Journal d'activité</li>
                            <li><i class="fas fa-check text-success me-2"></i>Gestion multi-comptes</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12">
                    <div class="enhanced-card p-4">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold mb-2">Fonctionnalités Avancées</h4>
                            <p class="text-muted">Des outils puissants pour une sécurité maximale</p>
                        </div>
                        <div class="row g-4">
                            <div class="col-md-3 col-6 text-center">
                                <i class="fas fa-shield-alt fa-2x text-gradient mb-3"></i>
                                <h6 class="fw-bold">Protection DDoS</h6>
                                <small class="text-muted">Protection contre les attaques</small>
                            </div>
                            <div class="col-md-3 col-6 text-center">
                                <i class="fas fa-bolt fa-2x text-gradient mb-3"></i>
                                <h6 class="fw-bold">Haute Performance</h6>
                                <small class="text-muted">Temps de réponse < 100ms</small>
                            </div>
                            <div class="col-md-3 col-6 text-center">
                                <i class="fas fa-sync-alt fa-2x text-gradient mb-3"></i>
                                <h6 class="fw-bold">Backup Auto</h6>
                                <small class="text-muted">Sauvegarde automatique</small>
                            </div>
                            <div class="col-md-3 col-6 text-center">
                                <i class="fas fa-headset fa-2x text-gradient mb-3"></i>
                                <h6 class="fw-bold">Support 24/7</h6>
                                <small class="text-muted">Assistance permanente</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-dark text-white">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="newsletter-card p-5 rounded-4">
                        <div class="row align-items-center">
                            <div class="col-lg-8 mb-4 mb-lg-0">
                                <h2 class="fw-bold mb-3">Restez Informé</h2>
                                <p class="opacity-75 mb-0">
                                    Abonnez-vous à notre newsletter pour recevoir les dernières actualités sur la sécurité, 
                                    des conseils et des offres exclusives.
                                </p>
                            </div>
                            <div class="col-lg-4 text-center">
                                <i class="fas fa-paper-plane fa-4x text-gradient mb-3"></i>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <?php if (isset($_SESSION['newsletter_success'])): ?>
                                <div class="alert alert-success animate__animated animate__fadeIn">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <?php echo $_SESSION['newsletter_success']; unset($_SESSION['newsletter_success']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($_SESSION['newsletter_error'])): ?>
                                <div class="alert alert-danger animate__animated animate__fadeIn">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <?php echo $_SESSION['newsletter_error']; unset($_SESSION['newsletter_error']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="newsletter_subscribe.php" class="mt-3">
                                <div class="input-group">
                                    <input type="email" 
                                           class="form-control form-control-lg" 
                                           name="email" 
                                           placeholder="Votre adresse email" 
                                           required>
                                    <button type="submit" class="btn btn-gradient btn-lg px-4">
                                        <i class="fas fa-paper-plane me-2"></i>S'abonner
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="text-center fw-bold mb-5">Nos Utilisateurs Vérifiés</h2>
            <p class="text-center text-muted lead mb-5">Découvrez notre communauté croissante d'utilisateurs qui font confiance à SecureAuth</p>
            
            <?php
            
                $stmt = $pdo->prepare("
                    SELECT username, email, created_at, last_login 
                    FROM users 
                    WHERE verified = 1 and is_admin != 1
                    ORDER BY created_at DESC 
                    LIMIT 6
                ");
                $stmt->execute();
                $verified_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($verified_users) > 0):
            ?>
            
            <div class="row g-4">
                <?php foreach ($verified_users as $user): 
                
                    $initials = strtoupper(substr($user['username'], 0, 2));
                    
                    
                    $colors = ['#4a6bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8', '#6610f2'];
                    $color_index = ord(strtolower($user['username'][0])) % count($colors);
                    $avatar_color = $colors[$color_index];
                    
                    
                    $join_date = new DateTime($user['created_at']);
                    $now = new DateTime();
                    $interval = $join_date->diff($now);
                    
                    if ($interval->y > 0) {
                        $time_ago = "Membre depuis {$interval->y} an" . ($interval->y > 1 ? 's' : '');
                    } elseif ($interval->m > 0) {
                        $time_ago = "Membre depuis {$interval->m} mois";
                    } else {
                        $time_ago = "Nouveau membre";
                    }
                ?>
                
                <div class="col-md-4 mb-4">
                    <div class="user-card p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3" style="background-color: <?php echo $avatar_color; ?>">
                                <?php echo $initials; ?>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($user['username']); ?></h6>
                                <small class="text-muted"><?php echo $time_ago; ?></small>
                            </div>
                        </div>
                        
                        <div class="user-info mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-envelope me-1"></i>
                                    <?php 
                                        $email_parts = explode('@', $user['email']);
                                        $username_part = $email_parts[0];
                                        $domain = $email_parts[1];
                    
                                        if (strlen($username_part) > 3) {
                                            $hidden_username = substr($username_part, 0, 3) . '***';
                                        } else {
                                            $hidden_username = $username_part . '***';
                                        }
                                        echo htmlspecialchars($hidden_username . '@' . $domain);
                                    ?>
                                </small>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    Inscrit le <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                                </small>
                                
                                <?php if ($user['last_login']): ?>
                                <small class="text-muted">
                                    <i class="fas fa-sign-in-alt me-1"></i>
                                    Dernière connexion
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="user-status">
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i>Vérifié
                            </span>
                            
                            <?php if (strtotime($user['created_at']) > strtotime('-7 days')): ?>
                            <span class="badge bg-primary ms-2">
                                <i class="fas fa-star me-1"></i>Nouveau
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($user['last_login'] && strtotime($user['last_login']) > strtotime('-1 day')): ?>
                            <span class="badge bg-warning ms-2">
                                <i class="fas fa-bolt me-1"></i>Actif aujourd'hui
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <?php endforeach; ?>
            </div>
            
            
            <div class="row mt-5">
                <div class="col-12">
                    <div class="stats-summary p-4 rounded-3">
                        <div class="row text-center">
                            <div class="col-md-3 col-6 mb-3">
                                <?php
                                $total_stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE verified = 1");
                                $total_verified = $total_stmt->fetchColumn();
                                ?>
                                <h3 class="fw-bold text-gradient"><?php echo $total_verified; ?></h3>
                                <p class="mb-0 text-muted">Utilisateurs vérifiés</p>
                            </div>
                            
                            <div class="col-md-3 col-6 mb-3">
                                <?php
                                $today_stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(last_login) = CURDATE()");
                                $active_today = $today_stmt->fetchColumn();
                                ?>
                                <h3 class="fw-bold text-gradient"><?php echo $active_today; ?></h3>
                                <p class="mb-0 text-muted">Actifs aujourd'hui</p>
                            </div>
                            
                            <div class="col-md-3 col-6 mb-3">
                                <?php
                                $week_stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
                                $new_this_week = $week_stmt->fetchColumn();
                                ?>
                                <h3 class="fw-bold text-gradient"><?php echo $new_this_week; ?></h3>
                                <p class="mb-0 text-muted">Nouveaux cette semaine</p>
                            </div>
                            
                            <div class="col-md-3 col-6 mb-3">
                                <?php
            
                                $all_users_stmt = $pdo->query("SELECT COUNT(*) FROM users");
                                $all_users = $all_users_stmt->fetchColumn();
                                $verification_rate = $all_users > 0 ? round(($total_verified / $all_users) * 100) : 0;
                                ?>
                                <h3 class="fw-bold text-gradient"><?php echo $verification_rate; ?>%</h3>
                                <p class="mb-0 text-muted">Taux de vérification</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php else: ?>
            
            <div class="text-center py-5">
                <div class="empty-state mb-4">
                    <i class="fas fa-users fa-5x text-muted mb-4"></i>
                    <h4 class="fw-bold mb-3">Aucun utilisateur vérifié pour le moment</h4>
                    <p class="text-muted mb-4">Soyez le premier à rejoindre notre communauté sécurisée !</p>
                    <a href="register.php" class="btn btn-gradient btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Devenir le premier membre
                    </a>
                </div>
            </div>
            
            <?php endif; ?>
            
        </div>
    </section>

    <style>
        .user-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: #4a6bff;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2em;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .user-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
        }
        
        .user-status {
            margin-top: 15px;
        }
        
        .stats-summary {
            color: white;
        }
        
        .stats-summary h3 {
            color: white !important;
            font-size: 2.5em;
        }
        
        .stats-summary p {
            color: rgba(255, 255, 255, 0.8);
        }
        
        .empty-state {
            max-width: 500px;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .user-card {
                padding: 20px;
            }
            
            .user-avatar {
                width: 50px;
                height: 50px;
                font-size: 1em;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });
            
            document.querySelectorAll('.user-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
            
            
            const userCards = document.querySelectorAll('.user-card');
            userCards.forEach(card => {
                const joinDateElement = card.querySelector('.text-muted .fa-calendar-alt').parentNode;
                const originalText = joinDateElement.textContent;
                
            
                const timeElement = joinDateElement.querySelector('time');
                if (timeElement) {
                    const timestamp = timeElement.getAttribute('datetime');
                    const date = new Date(timestamp);
                    const localDate = date.toLocaleDateString('fr-FR', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    
                    joinDateElement.title = 'Inscription le ' + localDate;
                }
            });
            
            
            const statsNumbers = document.querySelectorAll('.stats-summary h3');
            statsNumbers.forEach(number => {
                const originalText = number.textContent;
                const targetValue = parseInt(originalText);
                
            
                let current = 0;
                const increment = targetValue / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= targetValue) {
                        number.textContent = originalText;
                        clearInterval(timer);
                    } else {
                        number.textContent = Math.floor(current);
                    }
                }, 30);
            });
        });
    </script>

    
    <section class="py-5 bg-primary text-white">
        <div class="container py-5">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-4">Prêt à sécuriser vos applications ?</h2>
                    <p class="lead mb-5">Rejoignez des milliers d'entreprises qui font confiance à SecureAuth pour protéger leurs données.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="register.php" class="btn btn-light btn-lg px-5">
                            <i class="fas fa-play-circle me-2"></i>Commencer l'essai gratuit
                        </a>
                        <a href="contact.php" class="btn btn-outline-light btn-lg px-5">
                            <i class="fas fa-comments me-2"></i>Contact commercial
                        </a>
                    </div>
                    <p class="mt-4 small opacity-75">
                        <i class="fas fa-info-circle me-1"></i>
                        Aucune carte bancaire requise • Essai de 30 jours
                    </p>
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
            
            const cookieConsent = document.getElementById('cookieConsent');
            if (!localStorage.getItem('cookiesAccepted')) {
                setTimeout(() => cookieConsent.style.display = 'block', 2000);
            }
            
            document.getElementById('cookieAccept').addEventListener('click', () => {
                localStorage.setItem('cookiesAccepted', 'true');
                cookieConsent.style.display = 'none';
            });
            
            document.getElementById('cookieReject').addEventListener('click', () => {
                localStorage.setItem('cookiesRejected', 'true');
                cookieConsent.style.display = 'none';
            });
            
        
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                let count = 0;
                const increment = target / 100;
                
                const updateCount = () => {
                    if (count < target) {
                        count += increment;
                        counter.innerText = Math.floor(count) + '+';
                        setTimeout(updateCount, 20);
                    } else {
                        counter.innerText = target + '+';
                    }
                };
                
        
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCount();
                            observer.unobserve(entry.target);
                        }
                    });
                });
                
                observer.observe(counter);
            });
            
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar-custom');
                if (window.scrollY > 50) {
                    navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                    navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
                } else {
                    navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                    navbar.style.boxShadow = 'none';
                }
            });
            
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const emailInputs = this.querySelectorAll('input[type="email"]');
                    emailInputs.forEach(input => {
                        if (!input.value.includes('@')) {
                            e.preventDefault();
                            input.classList.add('is-invalid');
                            input.nextElementSibling?.classList.add('invalid-feedback');
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>