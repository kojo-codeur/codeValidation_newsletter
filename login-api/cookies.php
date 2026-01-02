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
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique des Cookies - SecureAuth</title>
    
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
            line-height: 1.8;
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
        
        .legal-hero {
            background: var(--gradient);
            color: white;
            padding: 100px 0 60px;
            position: relative;
            overflow: hidden;
        }
        
        .legal-hero::before {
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
        
        .legal-content {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 50px;
            margin-top: -50px;
            position: relative;
            z-index: 1;
        }
        
        .cookie-type {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .cookie-type h5 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .cookie-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .cookie-table th {
            background: #f8f9fa;
            border: none;
            padding: 15px;
            font-weight: 600;
        }
        
        .cookie-table td {
            padding: 15px;
            vertical-align: top;
            border-top: 1px solid #eee;
        }
        
        .essential {
            color: #28a745;
            font-weight: 600;
        }
        
        .functional {
            color: #17a2b8;
            font-weight: 600;
        }
        
        .analytics {
            color: #ffc107;
            font-weight: 600;
        }
        
        .marketing {
            color: #dc3545;
            font-weight: 600;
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
            .legal-content {
                padding: 25px;
                margin-top: -30px;
            }
            
            .legal-hero {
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

    <section class="legal-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Politique des Cookies</h1>
                    <p class="lead mb-0">Dernière mise à jour : <?php echo date('d/m/Y'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="legal-content">
                <div class="alert alert-info mb-5">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-2">Important</h5>
                            <p class="mb-0">Cette politique explique comment SecureAuth utilise les cookies et technologies similaires. En utilisant notre site, vous consentez à l'utilisation de cookies conformément à cette politique.</p>
                        </div>
                    </div>
                </div>
                
                <h2 class="fw-bold mb-4">1. Qu'est-ce qu'un cookie ?</h2>
                <p class="mb-4">Un cookie est un petit fichier texte stocké sur votre appareil (ordinateur, tablette, smartphone) lorsque vous visitez un site web. Les cookies permettent au site de reconnaître votre appareil et de stocker des informations sur vos préférences ou vos actions.</p>
                
                <h2 class="fw-bold mb-4">2. Types de cookies que nous utilisons</h2>
                
                <div class="row mb-5">
                    <div class="col-md-6 mb-4">
                        <div class="cookie-type">
                            <h5 class="essential"><i class="fas fa-shield-alt me-2"></i>Cookies essentiels</h5>
                            <p class="mb-0">Nécessaires au fonctionnement du site. Ils permettent la navigation et l'accès aux fonctionnalités sécurisées. Ces cookies ne peuvent pas être désactivés.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="cookie-type">
                            <h5 class="functional"><i class="fas fa-cogs me-2"></i>Cookies fonctionnels</h5>
                            <p class="mb-0">Améliorent l'expérience utilisateur en mémorisant vos préférences (langue, paramètres d'affichage, etc.).</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="cookie-type">
                            <h5 class="analytics"><i class="fas fa-chart-bar me-2"></i>Cookies analytiques</h5>
                            <p class="mb-0">Nous aident à comprendre comment les visiteurs interagissent avec notre site en collectant des informations anonymes.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="cookie-type">
                            <h5 class="marketing"><i class="fas fa-bullhorn me-2"></i>Cookies marketing</h5>
                            <p class="mb-0">Utilisés pour afficher des publicités pertinentes en fonction de vos centres d'intérêt.</p>
                        </div>
                    </div>
                </div>
                
                <h2 class="fw-bold mb-4">3. Cookies utilisés sur SecureAuth</h2>
                
                <div class="cookie-table mb-5">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom du cookie</th>
                                <th>Type</th>
                                <th>Durée</th>
                                <th>Finalité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>session_id</strong></td>
                                <td><span class="essential">Essentiel</span></td>
                                <td>Session</td>
                                <td>Maintenir votre session utilisateur sécurisée</td>
                            </tr>
                            <tr>
                                <td><strong>csrf_token</strong></td>
                                <td><span class="essential">Essentiel</span></td>
                                <td>Session</td>
                                <td>Protection contre les attaques CSRF</td>
                            </tr>
                            <tr>
                                <td><strong>language</strong></td>
                                <td><span class="functional">Fonctionnel</span></td>
                                <td>1 an</td>
                                <td>Mémoriser votre préférence linguistique</td>
                            </tr>
                            <tr>
                                <td><strong>theme</strong></td>
                                <td><span class="functional">Fonctionnel</span></td>
                                <td>1 an</td>
                                <td>Mémoriser votre thème (clair/sombre)</td>
                            </tr>
                            <tr>
                                <td><strong>cookies_accepted</strong></td>
                                <td><span class="functional">Fonctionnel</span></td>
                                <td>1 an</td>
                                <td>Mémoriser votre consentement aux cookies</td>
                            </tr>
                            <tr>
                                <td><strong>_ga</strong></td>
                                <td><span class="analytics">Analytique</span></td>
                                <td>2 ans</td>
                                <td>Suivi Google Analytics</td>
                            </tr>
                            <tr>
                                <td><strong>_gid</strong></td>
                                <td><span class="analytics">Analytique</span></td>
                                <td>24 heures</td>
                                <td>Suivi Google Analytics</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <h2 class="fw-bold mb-4">4. Comment gérer vos cookies</h2>
                
                <div class="row mb-5">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-sliders-h text-gradient me-2"></i>Paramètres du navigateur</h5>
                                <p class="card-text">La plupart des navigateurs vous permettent de :</p>
                                <ul>
                                    <li>Voir les cookies stockés</li>
                                    <li>Supprimer des cookies spécifiques</li>
                                    <li>Bloquer les cookies tiers</li>
                                    <li>Bloquer tous les cookies</li>
                                </ul>
                                <p class="card-text"><small>Note : Le blocage des cookies essentiels peut affecter le fonctionnement du site.</small></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-tools text-gradient me-2"></i>Outils de gestion</h5>
                                <p class="card-text">Vous pouvez utiliser :</p>
                                <ul>
                                    <li>Notre bannière de consentement</li>
                                    <li>Extensions de navigateur</li>
                                    <li>Outils de protection de la vie privée</li>
                                    <li>Mode navigation privée</li>
                                </ul>
                                <div class="mt-3">
                                    <a href="#cookie-settings" class="btn btn-outline-primary" data-bs-toggle="modal">
                                        <i class="fas fa-cog me-2"></i>Gérer mes préférences
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h2 class="fw-bold mb-4">5. Vos droits</h2>
                <p>Conformément au RGPD et à la loi Informatique et Libertés, vous disposez des droits suivants :</p>
                <ul class="mb-4">
                    <li><strong>Droit d'information :</strong> Être informé de l'utilisation des cookies</li>
                    <li><strong>Droit de consentement :</strong> Donner ou retirer votre consentement</li>
                    <li><strong>Droit d'opposition :</strong> Vous opposer à certains cookies</li>
                    <li><strong>Droit d'accès :</strong> Savoir quels cookies sont utilisés</li>
                    <li><strong>Droit de suppression :</strong> Supprimer les cookies existants</li>
                </ul>
                
                <h2 class="fw-bold mb-4">6. Cookies tiers</h2>
                <p>Certains cookies peuvent être placés par des tiers. Nous utilisons notamment :</p>
                <ul class="mb-4">
                    <li><strong>Google Analytics :</strong> Pour analyser l'utilisation du site</li>
                    <li><strong>Services de support :</strong> Pour le chat en direct</li>
                    <li><strong>Réseaux sociaux :</strong> Pour les fonctionnalités de partage</li>
                </ul>
                <p class="text-muted"><small>Nous vous recommandons de consulter les politiques de confidentialité de ces tiers pour plus d'informations.</small></p>
                
                <h2 class="fw-bold mb-4">7. Mises à jour de cette politique</h2>
                <p class="mb-4">Nous pouvons mettre à jour cette politique des cookies occasionnellement. Les modifications prendront effet dès leur publication sur cette page. Nous vous encourageons à consulter régulièrement cette page pour rester informé.</p>
                
                <div class="alert alert-warning">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-2">Conséquences de la désactivation</h5>
                            <p class="mb-0">La désactivation de certains cookies peut affecter votre expérience sur notre site, notamment en limitant certaines fonctionnalités ou en empêchant l'accès à des zones sécurisées.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <a href="privacy.php" class="btn btn-outline-primary me-3">
                        <i class="fas fa-file-contract me-2"></i>Politique de confidentialité
                    </a>
                    <a href="terms.php" class="btn btn-outline-primary">
                        <i class="fas fa-balance-scale me-2"></i>Conditions d'utilisation
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="cookie-settings" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-gradient text-white">
                    <h5 class="modal-title"><i class="fas fa-cog me-2"></i>Préférences des cookies</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-4">Sélectionnez les types de cookies que vous acceptez :</p>
                    
                    <div class="mb-4">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="essentialCookies" checked disabled>
                            <label class="form-check-label fw-bold" for="essentialCookies">
                                <span class="essential">Cookies essentiels</span>
                                <small class="d-block text-muted">Nécessaires au fonctionnement du site. Ne peuvent pas être désactivés.</small>
                            </label>
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="functionalCookies" checked>
                            <label class="form-check-label fw-bold" for="functionalCookies">
                                <span class="functional">Cookies fonctionnels</span>
                                <small class="d-block text-muted">Améliorent votre expérience en mémorisant vos préférences.</small>
                            </label>
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="analyticsCookies">
                            <label class="form-check-label fw-bold" for="analyticsCookies">
                                <span class="analytics">Cookies analytiques</span>
                                <small class="d-block text-muted">Nous aident à améliorer le site en analysant son utilisation.</small>
                            </label>
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="marketingCookies">
                            <label class="form-check-label fw-bold" for="marketingCookies">
                                <span class="marketing">Cookies marketing</span>
                                <small class="d-block text-muted">Personnalisent les publicités en fonction de vos centres d'intérêt.</small>
                            </label>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Vos préférences seront sauvegardées pour 1 an. Vous pouvez les modifier à tout moment.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tout refuser</button>
                    <button type="button" class="btn btn-gradient" id="saveCookieSettings">
                        <i class="fas fa-save me-2"></i>Enregistrer mes préférences
                    </button>
                </div>
            </div>
        </div>
    </div>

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
            const saveButton = document.getElementById('saveCookieSettings');
            if (saveButton) {
                saveButton.addEventListener('click', function() {
                    const functional = document.getElementById('functionalCookies').checked;
                    const analytics = document.getElementById('analyticsCookies').checked;
                    const marketing = document.getElementById('marketingCookies').checked;
                    
                    localStorage.setItem('cookiePreferences', JSON.stringify({
                        functional: functional,
                        analytics: analytics,
                        marketing: marketing,
                        timestamp: new Date().getTime()
                    }));
                    
                    const modal = bootstrap.Modal.getInstance(document.getElementById('cookie-settings'));
                    modal.hide();
                    
                    showNotification('Vos préférences de cookies ont été enregistrées.', 'success');
                });
            }
            
            const preferences = JSON.parse(localStorage.getItem('cookiePreferences') || '{}');
            if (preferences.functional !== undefined) {
                document.getElementById('functionalCookies').checked = preferences.functional;
            }
            if (preferences.analytics !== undefined) {
                document.getElementById('analyticsCookies').checked = preferences.analytics;
            }
            if (preferences.marketing !== undefined) {
                document.getElementById('marketingCookies').checked = preferences.marketing;
            }
            
            function showNotification(message, type = 'info') {
                const alert = document.createElement('div');
                alert.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
                alert.style.top = '20px';
                alert.style.right = '20px';
                alert.style.zIndex = '9999';
                alert.style.minWidth = '300px';
                alert.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alert);
                
                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }
            
            const analyticsAccepted = preferences.analytics !== false;
            if (!analyticsAccepted && typeof gtag !== 'undefined') {
                window['ga-disable-<?php echo GOOGLE_ANALYTICS_ID; ?>'] = true;
            }
        });
    </script>
</body>
</html>