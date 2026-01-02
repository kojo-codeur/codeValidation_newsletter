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
    <title>Politique de Confidentialité - SecureAuth</title>
    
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
        
        .clause {
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #eee;
        }
        
        .clause:last-child {
            border-bottom: none;
        }
        
        .data-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin: 20px 0;
        }
        
        .data-table th {
            background: #f8f9fa;
            border: none;
            padding: 15px;
            font-weight: 600;
        }
        
        .data-table td {
            padding: 15px;
            vertical-align: top;
            border-top: 1px solid #eee;
        }
        
        .privacy-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 600;
            margin: 2px;
        }
        
        .required-badge {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .optional-badge {
            background: #fff3cd;
            color: #856404;
        }
        
        .gdpr-rights {
            background: #e2f4e8;
            border-left: 4px solid #28a745;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        
        .contact-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            margin: 20px 0;
            text-align: center;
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
                    <h1 class="display-4 fw-bold mb-4">Politique de Confidentialité</h1>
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
                        <i class="fas fa-shield-alt fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-2">Votre vie privée nous importe</h5>
                            <p class="mb-0">Cette politique explique comment nous collectons, utilisons, partageons et protégeons vos informations personnelles lorsque vous utilisez SecureAuth.</p>
                        </div>
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">1. Responsable du traitement</h2>
                    <p>Le responsable du traitement de vos données personnelles est :</p>
                    <address class="mb-3">
                        <strong>SecureAuth SAS</strong><br>
                        123 Rue de la Sécurité<br>
                        75000 Secure Ville<br>
                        France<br>
                        SIRET : 123 456 789 00010<br>
                        Email : privacy@secureauth.com
                    </address>
                    <p>Notre Délégué à la Protection des Données (DPO) est joignable à : <a href="mailto:dpo@secureauth.com">dpo@secureauth.com</a></p>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">2. Données que nous collectons</h2>
                    <p>Nous collectons différents types de données :</p>
                    
                    <div class="data-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Type de données</th>
                                    <th>Exemples</th>
                                    <th>Base légale</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Données d'identification</td>
                                    <td>Nom, prénom, email</td>
                                    <td><span class="privacy-badge required-badge">Contractuel</span></td>
                                </tr>
                                <tr>
                                    <td>Données de connexion</td>
                                    <td>IP, horodatage, user agent</td>
                                    <td><span class="privacy-badge required-badge">Légitime intérêt</span></td>
                                </tr>
                                <tr>
                                    <td>Données de profil</td>
                                    <td>Préférences, paramètres</td>
                                    <td><span class="privacy-badge optional-badge">Consentement</span></td>
                                </tr>
                                <tr>
                                    <td>Données de paiement</td>
                                    <td>Informations de facturation</td>
                                    <td><span class="privacy-badge required-badge">Contractuel</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <p class="mt-3"><strong>Nous ne collectons PAS :</strong></p>
                    <ul>
                        <li>Données sensibles (origine raciale, opinions politiques, etc.)</li>
                        <li>Données de localisation précises sans consentement</li>
                        <li>Données biométriques</li>
                    </ul>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">3. Utilisation des données</h2>
                    <p>Nous utilisons vos données pour :</p>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title text-primary"><i class="fas fa-cogs me-2"></i>Fonctionnement</h5>
                                    <ul class="mb-0">
                                        <li>Fournir et maintenir le service</li>
                                        <li>Authentifier les utilisateurs</li>
                                        <li>Gérer votre compte</li>
                                        <li>Traiter les paiements</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title text-primary"><i class="fas fa-chart-line me-2"></i>Amélioration</h5>
                                    <ul class="mb-0">
                                        <li>Analyser l'utilisation du service</li>
                                        <li>Développer de nouvelles fonctionnalités</li>
                                        <li>Améliorer la sécurité</li>
                                        <li>Personnaliser l'expérience</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">4. Partage des données</h2>
                    <p>Nous ne vendons pas vos données personnelles. Nous pouvons partager vos données avec :</p>
                    
                    <div class="data-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Destinataire</th>
                                    <th>Finalité</th>
                                    <th>Pays</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Prestataires techniques</td>
                                    <td>Hébergement, maintenance</td>
                                    <td>France/UE</td>
                                </tr>
                                <tr>
                                    <td>Processeurs de paiement</td>
                                    <td>Traitement des paiements</td>
                                    <td>Monde (PCI-DSS)</td>
                                </tr>
                                <tr>
                                    <td>Autorités légales</td>
                                    <td>Obligations légales</td>
                                    <td>Selon juridiction</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <p class="mt-3">Tous nos sous-traitants sont soumis à des accords de confidentialité stricts et ne peuvent utiliser vos données que pour les services que nous leur demandons.</p>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">5. Sécurité des données</h2>
                    <p>Nous mettons en œuvre des mesures de sécurité techniques et organisationnelles appropriées pour protéger vos données :</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Chiffrement :</strong> AES-256 pour les données au repos et en transit</li>
                                <li><strong>Authentification :</strong> 2FA obligatoire pour les comptes sensibles</li>
                                <li><strong>Accès :</strong> Principe du moindre privilège</li>
                                <li><strong>Audit :</strong> Logs de sécurité complets</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Backup :</strong> Sauvegardes journalières chiffrées</li>
                                <li><strong>Formation :</strong> Personnel formé à la sécurité</li>
                                <li><strong>Tests :</strong> Pentests réguliers</li>
                                <li><strong>Certifications :</strong> ISO 27001, SOC 2</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Votre responsabilité :</strong> Vous devez protéger vos identifiants de connexion et utiliser des mots de passe forts.
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">6. Conservation des données</h2>
                    <p>Nous conservons vos données uniquement aussi longtemps que nécessaire :</p>
                    
                    <div class="data-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Type de données</th>
                                    <th>Durée de conservation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Données de compte actif</td>
                                    <td>Durée du compte + 1 an</td>
                                </tr>
                                <tr>
                                    <td>Logs de connexion</td>
                                    <td>12 mois</td>
                                </tr>
                                <tr>
                                    <td>Données de facturation</td>
                                    <td>10 ans (obligation légale)</td>
                                </tr>
                                <tr>
                                    <td>Cookies analytiques</td>
                                    <td>26 mois maximum</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">7. Vos droits RGPD</h2>
                    
                    <div class="gdpr-rights">
                        <p>Conformément au Règlement Général sur la Protection des Données (RGPD), vous disposez des droits suivants :</p>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <ul>
                                    <li><strong>Droit d'accès :</strong> Accéder à vos données</li>
                                    <li><strong>Droit de rectification :</strong> Corriger vos données</li>
                                    <li><strong>Droit à l'effacement :</strong> Supprimer vos données</li>
                                    <li><strong>Droit à la limitation :</strong> Limiter le traitement</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li><strong>Droit à la portabilité :</strong> Récupérer vos données</li>
                                    <li><strong>Droit d'opposition :</strong> Vous opposer au traitement</li>
                                    <li><strong>Droit de retrait :</strong> Retirer votre consentement</li>
                                    <li><strong>Droit de plainte :</strong> Saisir la CNIL</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <p class="mt-3">Pour exercer vos droits, contactez notre DPO à <a href="mailto:dpo@secureauth.com">dpo@secureauth.com</a>. Nous répondrons dans un délai maximum d'un mois.</p>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">8. Transferts internationaux</h2>
                    <p>Vos données sont principalement stockées dans l'Union Européenne (France). En cas de transfert hors UE, nous nous assurons que :</p>
                    <ul>
                        <li>Le pays bénéficie d'une décision d'adéquation de la Commission Européenne</li>
                        <li>Des Clauses Contractuelles Types sont mises en place</li>
                        <li>Des garanties supplémentaires sont appliquées si nécessaire</li>
                    </ul>
                </div>
                
                <div class="contact-box">
                    <h3 class="fw-bold mb-3">Exercer vos droits</h3>
                    <p>Pour toute question concernant cette politique ou pour exercer vos droits, contactez notre DPO :</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                        <a href="mailto:dpo@secureauth.com" class="btn btn-primary">
                            <i class="fas fa-envelope me-2"></i>Envoyer un email
                        </a>
                        <a href="contact.php" class="btn btn-outline-primary">
                            <i class="fas fa-phone me-2"></i>Nous appeler
                        </a>
                        <a href="gdpr.php" class="btn btn-outline-primary">
                            <i class="fas fa-file-alt me-2"></i>En savoir plus
                        </a>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <a href="terms.php" class="btn btn-outline-primary me-3">
                        <i class="fas fa-file-contract me-2"></i>Conditions d'utilisation
                    </a>
                    <a href="cookies.php" class="btn btn-outline-primary">
                        <i class="fas fa-cookie me-2"></i>Politique des cookies
                    </a>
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
    
            const headings = document.querySelectorAll('.clause h2');
            headings.forEach((heading, index) => {
                const id = 'privacy-section-' + (index + 1);
                heading.id = id;
                
                const anchor = document.createElement('a');
                anchor.href = '#' + id;
                anchor.className = 'anchor-link ms-2';
                anchor.innerHTML = '<i class="fas fa-link text-muted"></i>';
                anchor.style.fontSize = '0.8em';
                heading.appendChild(anchor);
            });
            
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
            
            const contentElement = document.querySelector('.legal-content');
            if (contentElement) {
                const summary = document.createElement('div');
                summary.className = 'card mb-5';
                summary.innerHTML = `
                    <div class="card-header bg-gradient text-white">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Sommaire</h5>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0" id="privacy-summary"></ol>
                    </div>
                `;
                
                contentElement.insertBefore(summary, contentElement.firstChild);
                
                const summaryList = document.getElementById('privacy-summary');
                headings.forEach((heading, index) => {
                    const listItem = document.createElement('li');
                    const link = document.createElement('a');
                    link.href = '#privacy-section-' + (index + 1);
                    link.textContent = heading.textContent.replace('🔗', '');
                    link.className = 'text-decoration-none';
                    listItem.appendChild(link);
                    summaryList.appendChild(listItem);
                });
            }
            
            const badges = document.querySelectorAll('.privacy-badge');
            badges.forEach(badge => {
                badge.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.1)';
                });
                badge.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>