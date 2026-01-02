<?php
session_start();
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

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE verified = 1");
    $verified_users = $stmt->fetchColumn();
} catch (PDOException $e) {
    $verified_users = 158;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonctionnalités - SecureAuth</title>
    
    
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
        
        .features-hero {
            background: var(--gradient);
            color: white;
            padding: 100px 0 60px;
            position: relative;
            overflow: hidden;
        }
        
        .features-hero::before {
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
        
        .feature-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            border-color: var(--primary-color);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .feature-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--gradient);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
        }
        
        .comparison-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .comparison-table th {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 20px;
        }
        
        .comparison-table td {
            padding: 15px 20px;
            vertical-align: middle;
        }
        
        .comparison-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .check-icon {
            color: #28a745;
            font-size: 1.2em;
        }
        
        .times-icon {
            color: #dc3545;
            font-size: 1.2em;
        }
        
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 30px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--gradient);
            border-radius: 3px;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .stats-number {
            font-size: 3em;
            font-weight: bold;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }
        
        footer a {
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        footer a:hover {
            color: #667eea !important;
            transform: translateX(5px);
        }
        
        @media (max-width: 768px) {
            .features-hero {
                padding: 80px 0 40px;
            }
            
            .stats-number {
                font-size: 2.5em;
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
                        <a class="nav-link active" href="features.php">
                            <i class="fas fa-star me-1"></i>Fonctionnalités
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pricing.php">
                            <i class="fas fa-tag me-1"></i>Tarifs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">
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

    <section class="features-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Fonctionnalités Complètes</h1>
                    <p class="lead mb-4">Découvrez toutes les fonctionnalités puissantes qui font de SecureAuth la solution d'authentification la plus avancée du marché.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#security-features" class="btn btn-light btn-lg">
                            <i class="fas fa-shield-alt me-2"></i>Sécurité
                        </a>
                        <a href="#management-features" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-cogs me-2"></i>Gestion
                        </a>
                        <a href="#api-features" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-code me-2"></i>API
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <i class="fas fa-rocket fa-10x opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $verified_users; ?>+</div>
                        <p class="text-muted mb-0">Clients actifs</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number">99.9%</div>
                        <p class="text-muted mb-0">Disponibilité</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number">24/7</div>
                        <p class="text-muted mb-0">Support</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number">256-bit</div>
                        <p class="text-muted mb-0">Chiffrement</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="security-features">
        <div class="container">
            <h2 class="section-title fw-bold">Sécurité Avancée</h2>
            <p class="text-muted mb-5">Des fonctionnalités de sécurité de niveau entreprise pour protéger vos données sensibles.</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card position-relative">
                        <span class="feature-badge">Premium</span>
                        <div class="feature-icon">
                            <i class="fas fa-lock fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Chiffrement AES-256</h4>
                        <p class="text-muted mb-3">Chiffrement de niveau militaire pour toutes vos données sensibles, y compris les mots de passe et les informations personnelles.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Chiffrement de bout en bout</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Protection contre les attaques par force brute</li>
                            <li><i class="fas fa-check text-success me-2"></i>Certification FIPS 140-2</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card position-relative">
                        <span class="feature-badge">Premium</span>
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">2FA & MFA</h4>
                        <p class="text-muted mb-3">Authentification à deux facteurs et multi-facteurs avec support SMS, email, applications d'authentification et clés de sécurité.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Support TOTP (Google Authenticator)</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>SMS et email de vérification</li>
                            <li><i class="fas fa-check text-success me-2"></i>Clés de sécurité FIDO2</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card position-relative">
                        <span class="feature-badge">Enterprise</span>
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Protection DDoS</h4>
                        <p class="text-muted mb-3">Protection avancée contre les attaques DDoS avec mitigation automatique et monitoring en temps réel.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Mitigation automatique</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Rate limiting intelligent</li>
                            <li><i class="fas fa-check text-success me-2"></i>Analytics en temps réel</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="management-features">
        <div class="container">
            <h2 class="section-title fw-bold">Gestion Utilisateurs</h2>
            <p class="text-muted mb-5">Des outils puissants pour gérer efficacement vos utilisateurs et leurs permissions.</p>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users-cog fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">RBAC Avancé</h4>
                        <p class="text-muted mb-3">Gestion des rôles et permissions avec système hiérarchique et héritage des permissions.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Rôles personnalisables</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Permissions granulaires</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Héritage hiérarchique</li>
                            <li><i class="fas fa-check text-success me-2"></i>Audit des permissions</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Analytics & Reporting</h4>
                        <p class="text-muted mb-3">Tableaux de bord analytiques complets avec rapports personnalisables et export des données.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Statistiques en temps réel</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Rapports personnalisables</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Export PDF/Excel</li>
                            <li><i class="fas fa-check text-success me-2"></i>Alertes configurables</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="api-features">
        <div class="container">
            <h2 class="section-title fw-bold">API & Intégration</h2>
            <p class="text-muted mb-5">API RESTful moderne avec documentation complète et support SDK.</p>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-code fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">API RESTful</h4>
                        <p class="text-muted mb-3">API RESTful moderne avec support JSON, pagination, filtres et rate limiting.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Support complet CRUD</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Webhooks en temps réel</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Documentation OpenAPI</li>
                            <li><i class="fas fa-check text-success me-2"></i>SDK pour 7 langages</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-plug fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Intégrations</h4>
                        <p class="text-muted mb-3">Intégrations prêtes à l'emploi avec les principales plateformes et services.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Google Workspace</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Microsoft 365</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Slack & Discord</li>
                            <li><i class="fas fa-check text-success me-2"></i>Webhooks personnalisés</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="section-title fw-bold">Comparaison des Fonctionnalités</h2>
            <p class="text-muted mb-5">Comparez les fonctionnalités disponibles dans nos différents plans.</p>
            
            <div class="comparison-table">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="30%">Fonctionnalité</th>
                            <th class="text-center">Gratuit</th>
                            <th class="text-center">Pro</th>
                            <th class="text-center">Entreprise</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Authentification basique</td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                        <tr>
                            <td>2FA (SMS/Email)</td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                        <tr>
                            <td>2FA (App/Clés)</td>
                            <td class="text-center"><i class="fas fa-times times-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                        <tr>
                            <td>Chiffrement AES-256</td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                        <tr>
                            <td>API RESTful</td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                        <tr>
                            <td>Limite d'utilisateurs</td>
                            <td class="text-center">100</td>
                            <td class="text-center">Illimité</td>
                            <td class="text-center">Illimité</td>
                        </tr>
                        <tr>
                            <td>Support 24/7</td>
                            <td class="text-center"><i class="fas fa-times times-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                        <tr>
                            <td>Analytics avancés</td>
                            <td class="text-center"><i class="fas fa-times times-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                        <tr>
                            <td>Protection DDoS</td>
                            <td class="text-center"><i class="fas fa-times times-icon"></i></td>
                            <td class="text-center"><i class="fas fa-times times-icon"></i></td>
                            <td class="text-center"><i class="fas fa-check check-icon"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="text-center mt-5">
                <a href="pricing.php" class="btn btn-gradient btn-lg px-5">
                    <i class="fas fa-tags me-2"></i>Voir les tarifs complets
                </a>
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
       
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            document.querySelectorAll('.feature-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
            
       
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') return;
                    
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
       
            const badges = document.querySelectorAll('.feature-badge');
            badges.forEach(badge => {
                if (badge.textContent === 'Premium') {
                    badge.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                } else if (badge.textContent === 'Enterprise') {
                    badge.style.background = 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)';
                }
            });
        });
    </script>
</body>
</html>