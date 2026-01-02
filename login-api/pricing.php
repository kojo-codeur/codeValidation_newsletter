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
    <title>Tarifs - SecureAuth</title>
    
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
        
        .pricing-hero {
            background: var(--gradient);
            color: white;
            padding: 100px 0 60px;
            position: relative;
            overflow: hidden;
        }
        
        .pricing-hero::before {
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
        
        .pricing-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px 30px;
            text-align: center;
            position: relative;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .pricing-card.popular {
            border-color: var(--primary-color);
            transform: scale(1.05);
        }
        
        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }
        
        .popular-badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--gradient);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9em;
        }
        
        .price-amount {
            font-size: 3.5em;
            font-weight: bold;
            color: var(--primary-color);
            line-height: 1;
        }
        
        .price-period {
            color: #6c757d;
            font-size: 1em;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 30px 0;
            text-align: left;
        }
        
        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        
        .feature-list li:last-child {
            border-bottom: none;
        }
        
        .feature-list .fa-check {
            color: #28a745;
            margin-right: 10px;
            font-size: 1.2em;
        }
        
        .feature-list .fa-times {
            color: #dc3545;
            margin-right: 10px;
            font-size: 1.2em;
        }
        
        .feature-list .fa-info-circle {
            color: #17a2b8;
            margin-left: 5px;
            cursor: help;
        }
        
        .toggle-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background: var(--gradient);
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }
        
        .faq-item {
            margin-bottom: 15px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #eee;
        }
        
        .faq-question {
            background: white;
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }
        
        .faq-answer {
            background: #f8f9fa;
            padding: 20px;
            display: none;
        }
        
        .faq-question.active {
            background: #f8f9fa;
        }
        
        .faq-question.active .fa-chevron-down {
            transform: rotate(180deg);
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
            .pricing-hero {
                padding: 80px 0 40px;
            }
            
            .pricing-card {
                padding: 30px 20px;
            }
            
            .pricing-card.popular {
                transform: scale(1);
            }
            
            .pricing-card.popular:hover {
                transform: translateY(-10px);
            }
            
            .price-amount {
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
                        <a class="nav-link" href="features.php">
                            <i class="fas fa-star me-1"></i>Fonctionnalités
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pricing.php">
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

    <section class="pricing-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Tarifs Transparents</h1>
                    <p class="lead mb-4">Choisissez le plan qui correspond à vos besoins en sécurité. Tous nos plans incluent les fonctionnalités essentielles.</p>
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="me-3">
                            <i class="fas fa-users fa-2x opacity-75"></i>
                        </div>
                        <div class="text-start">
                            <h3 class="mb-0"><?php echo $verified_users; ?>+</h3>
                            <p class="mb-0 opacity-75">Entreprises nous font confiance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="toggle-container">
                <span class="fs-5">Mensuel</span>
                <label class="toggle-switch">
                    <input type="checkbox" id="billingToggle">
                    <span class="toggle-slider"></span>
                </label>
                <span class="fs-5">Annuel <span class="badge bg-success">-20%</span></span>
            </div>
            
            <p class="text-center text-muted mb-5">
                <i class="fas fa-info-circle me-2"></i>
                L'abonnement annuel vous fait économiser 2 mois gratuitement.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
    
                <div class="col-lg-4">
                    <div class="pricing-card h-100">
                        <h3 class="fw-bold mb-3">Gratuit</h3>
                        <p class="text-muted mb-4">Parfait pour les projets personnels</p>
                        
                        <div class="price-display mb-4">
                            <div class="price-amount monthly">0€</div>
                            <div class="price-amount yearly d-none">0€</div>
                            <div class="price-period">/mois</div>
                        </div>
                        
                        <a href="register.php" class="btn btn-outline-primary btn-lg w-100 mb-4">
                            <i class="fas fa-rocket me-2"></i>Commencer gratuitement
                        </a>
                        
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Jusqu'à 100 utilisateurs</li>
                            <li><i class="fas fa-check"></i> Authentification basique</li>
                            <li><i class="fas fa-check"></i> 2FA par email/SMS</li>
                            <li><i class="fas fa-check"></i> Chiffrement AES-256</li>
                            <li><i class="fas fa-check"></i> API RESTful</li>
                            <li><i class="fas fa-times"></i> Support 24/7</li>
                            <li><i class="fas fa-times"></i> Analytics avancés</li>
                            <li><i class="fas fa-times"></i> Protection DDoS</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="pricing-card popular h-100">
                        <div class="popular-badge">Le plus populaire</div>
                        <h3 class="fw-bold mb-3">Pro</h3>
                        <p class="text-muted mb-4">Idéal pour les petites entreprises</p>
                        
                        <div class="price-display mb-4">
                            <div class="price-amount monthly">29€</div>
                            <div class="price-amount yearly d-none">23€<span class="fs-6 text-muted">/mois</span></div>
                            <div class="price-period monthly">/mois</div>
                            <div class="price-period yearly d-none">/mois <small class="text-success">(276€/an)</small></div>
                        </div>
                        
                        <a href="register.php?plan=pro" class="btn btn-gradient btn-lg w-100 mb-4">
                            <i class="fas fa-bolt me-2"></i>Choisir Pro
                        </a>
                        
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Utilisateurs illimités</li>
                            <li><i class="fas fa-check"></i> Authentification avancée</li>
                            <li><i class="fas fa-check"></i> 2FA application/clés</li>
                            <li><i class="fas fa-check"></i> Chiffrement AES-256</li>
                            <li><i class="fas fa-check"></i> API RESTful complète</li>
                            <li><i class="fas fa-check"></i> Support 24/7</li>
                            <li><i class="fas fa-check"></i> Analytics avancés</li>
                            <li><i class="fas fa-times"></i> Protection DDoS</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="pricing-card h-100">
                        <h3 class="fw-bold mb-3">Entreprise</h3>
                        <p class="text-muted mb-4">Pour les grandes organisations</p>
                        
                        <div class="price-display mb-4">
                            <div class="price-amount monthly">99€</div>
                            <div class="price-amount yearly d-none">79€<span class="fs-6 text-muted">/mois</span></div>
                            <div class="price-period monthly">/mois</div>
                            <div class="price-period yearly d-none">/mois <small class="text-success">(948€/an)</small></div>
                        </div>
                        
                        <a href="contact.php" class="btn btn-outline-primary btn-lg w-100 mb-4">
                            <i class="fas fa-headset me-2"></i>Contactez-nous
                        </a>
                        
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Utilisateurs illimités</li>
                            <li><i class="fas fa-check"></i> Toutes les fonctionnalités Pro</li>
                            <li><i class="fas fa-check"></i> Authentification SSO/SAML</li>
                            <li><i class="fas fa-check"></i> Chiffrement renforcé</li>
                            <li><i class="fas fa-check"></i> API prioritaire</li>
                            <li><i class="fas fa-check"></i> Support dédié</li>
                            <li><i class="fas fa-check"></i> Analytics personnalisés</li>
                            <li><i class="fas fa-check"></i> Protection DDoS</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Questions fréquentes</h2>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="faq-item">
                        <div class="faq-question">
                            Puis-je changer de plan à tout moment ?
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Oui, vous pouvez changer de plan à tout moment. Si vous passez à un plan supérieur, le changement est effectif immédiatement et vous êtes facturé au prorata. Si vous passez à un plan inférieur, le changement prendra effet à la fin de votre période de facturation en cours.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            Y a-t-il des frais cachés ?
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Non, tous nos prix sont TTC et sans frais cachés. Le prix affiché est le prix que vous payez. Seules les fonctionnalités optionnelles comme les intégrations personnalisées ou les services de migration peuvent engendrer des coûts supplémentaires, mais ils vous seront toujours communiqués à l'avance et nécessiteront votre accord.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            Proposez-vous un essai gratuit ?
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Oui, tous nos plans payants incluent un essai gratuit de 30 jours. Vous n'avez pas besoin de fournir vos informations de carte bancaire pour commencer l'essai. À la fin de la période d'essai, vous serez invité à choisir un plan de paiement pour continuer à utiliser le service.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            Puis-je annuler à tout moment ?
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Absolument. Vous pouvez annuler votre abonnement à tout moment depuis votre tableau de bord. Aucun préavis n'est requis. Si vous annulez en cours de période, vous continuerez à avoir accès au service jusqu'à la fin de la période déjà payée. Aucun remboursement n'est effectué pour les périodes partielles.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            Quels modes de paiement acceptez-vous ?
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Nous acceptons les cartes de crédit (Visa, MasterCard, American Express), PayPal, virements bancaires (pour les plans Entreprise) et prélèvements SEPA. Tous les paiements sont traités de manière sécurisée et nous ne stockons jamais vos informations de carte bancaire.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-primary text-white">
        <div class="container">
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
                        Aucune carte bancaire requise • Essai de 30 jours • Support 24/7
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
                            <a href="tel:+1234567890" class="text-white opacity-75">+1 234 567 890</a>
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
    
            const billingToggle = document.getElementById('billingToggle');
            const monthlyPrices = document.querySelectorAll('.monthly');
            const yearlyPrices = document.querySelectorAll('.yearly');
            
            billingToggle.addEventListener('change', function() {
                if (this.checked) {
    
                    monthlyPrices.forEach(price => price.classList.add('d-none'));
                    yearlyPrices.forEach(price => price.classList.remove('d-none'));
                } else {
    
                    monthlyPrices.forEach(price => price.classList.remove('d-none'));
                    yearlyPrices.forEach(price => price.classList.add('d-none'));
                }
            });
            
    
            const faqQuestions = document.querySelectorAll('.faq-question');
            faqQuestions.forEach(question => {
                question.addEventListener('click', function() {
                    const answer = this.nextElementSibling;
                    const isActive = this.classList.contains('active');
                    
    
                    faqQuestions.forEach(q => {
                        q.classList.remove('active');
                        q.nextElementSibling.style.display = 'none';
                    });
                    
    
                    if (!isActive) {
                        this.classList.add('active');
                        answer.style.display = 'block';
                    }
                });
            });
            
    
            if (faqQuestions.length > 0) {
                faqQuestions[0].click();
            }
            
    
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1
            });
            
            document.querySelectorAll('.pricing-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(50px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
            
    
            const tooltipTriggers = document.querySelectorAll('.fa-info-circle');
            tooltipTriggers.forEach(trigger => {
                trigger.addEventListener('mouseenter', function() {
                    const tooltip = document.createElement('div');
                    tooltip.className = 'tooltip-custom';
                    tooltip.textContent = this.getAttribute('data-tooltip') || 'Information';
                    tooltip.style.position = 'absolute';
                    tooltip.style.background = 'rgba(0,0,0,0.8)';
                    tooltip.style.color = 'white';
                    tooltip.style.padding = '5px 10px';
                    tooltip.style.borderRadius = '4px';
                    tooltip.style.fontSize = '0.8em';
                    tooltip.style.zIndex = '1000';
                    
                    const rect = this.getBoundingClientRect();
                    tooltip.style.left = rect.left + 'px';
                    tooltip.style.top = (rect.top - 30) + 'px';
                    
                    document.body.appendChild(tooltip);
                    
                    this.tooltipElement = tooltip;
                });
                
                trigger.addEventListener('mouseleave', function() {
                    if (this.tooltipElement) {
                        this.tooltipElement.remove();
                    }
                });
            });
            
            const planButtons = document.querySelectorAll('a[href*="plan="]');
            planButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!localStorage.getItem('selectedPlan')) {
                        e.preventDefault();
                        const plan = this.getAttribute('href').split('plan=')[1];
                        localStorage.setItem('selectedPlan', plan);
                        window.location.href = 'register.php?plan=' + plan;
                    }
                });
            });
        });
    </script>
</body>
</html>