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
    <title>Conditions d'Utilisation - SecureAuth</title>
    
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
        
        .definition-list dt {
            color: var(--primary-color);
            font-weight: 600;
            margin-top: 15px;
        }
        
        .definition-list dd {
            margin-left: 20px;
            margin-bottom: 10px;
        }
        
        .important-note {
            background: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        
        .warning-note {
            background: #fde8e8;
            border-left: 4px solid #dc3545;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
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
                    <h1 class="display-4 fw-bold mb-4">Conditions d'Utilisation</h1>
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
                            <p class="mb-0">Veuillez lire attentivement ces conditions d'utilisation avant d'utiliser nos services. En accédant ou en utilisant SecureAuth, vous acceptez d'être lié par ces conditions.</p>
                        </div>
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">1. Acceptation des conditions</h2>
                    <p>En accédant et en utilisant le site web SecureAuth (ci-après dénommé "le Service"), vous acceptez d'être lié par les présentes conditions d'utilisation, toutes les lois et réglementations applicables, et vous acceptez que vous êtes responsable du respect des lois locales applicables.</p>
                    
                    <div class="important-note">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Si vous n'acceptez pas ces conditions, vous ne devez pas utiliser ou accéder à ce site.
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">2. Définitions</h2>
                    <dl class="definition-list">
                        <dt>Service</dt>
                        <dd>Le site web SecureAuth et tous les services associés fournis par SecureAuth.</dd>
                        
                        <dt>Utilisateur</dt>
                        <dd>Toute personne ou entité qui accède ou utilise le Service.</dd>
                        
                        <dt>Compte</dt>
                        <dd>L'espace personnel créé par un Utilisateur pour accéder aux fonctionnalités du Service.</dd>
                        
                        <dt>Contenu</dt>
                        <dd>Toutes les informations, données, textes, images ou autres matériels disponibles via le Service.</dd>
                    </dl>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">3. Création de compte</h2>
                    <p>Pour utiliser certaines fonctionnalités du Service, vous devez créer un compte. Vous vous engagez à :</p>
                    <ul>
                        <li>Fournir des informations exactes, complètes et à jour</li>
                        <li>Maintenir la sécurité de votre mot de passe</li>
                        <li>Être responsable de toutes les activités sur votre compte</li>
                        <li>Notifier immédiatement toute violation de sécurité ou utilisation non autorisée</li>
                    </ul>
                    
                    <div class="warning-note">
                        <i class="fas fa-ban me-2"></i>
                        Vous ne devez pas créer un compte pour quelqu'un d'autre sans son autorisation explicite.
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">4. Restrictions d'utilisation</h2>
                    <p>Vous vous engagez à ne pas :</p>
                    <ul>
                        <li>Utiliser le Service à des fins illégales ou non autorisées</li>
                        <li>Violer les lois de votre juridiction</li>
                        <li>Copier, reproduire ou distribuer le Service sans autorisation</li>
                        <li>Tenter de contourner les mesures de sécurité</li>
                        <li>Utiliser des systèmes automatisés pour accéder au Service</li>
                        <li>Interférer avec le bon fonctionnement du Service</li>
                        <li>Transmettre des virus ou tout code de nature destructive</li>
                        <li>Collecter des informations personnelles sur d'autres utilisateurs</li>
                    </ul>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">5. Propriété intellectuelle</h2>
                    <p>Tous les droits de propriété intellectuelle sur le Service et son contenu sont la propriété exclusive de SecureAuth ou de ses concédants de licence. Le Service est protégé par les lois sur le droit d'auteur, les marques commerciales et autres lois applicables.</p>
                    
                    <p>Vous n'êtes pas autorisé à :</p>
                    <ul>
                        <li>Modifier, copier ou distribuer le matériel</li>
                        <li>Utiliser le matériel à des fins commerciales</li>
                        <li>Tenter de décompiler ou d'effectuer une ingénierie inverse de tout logiciel</li>
                        <li>Supprimer toute mention de droits d'auteur ou autres notices de propriété</li>
                    </ul>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">6. Responsabilité</h2>
                    <p>SecureAuth ne sera en aucun cas responsable de tout dommage direct, indirect, accessoire, spécial ou consécutif résultant de :</p>
                    <ul>
                        <li>L'utilisation ou l'impossibilité d'utiliser le Service</li>
                        <li>L'accès non autorisé ou l'altération de vos transmissions ou données</li>
                        <li>Les déclarations ou la conduite de tout tiers sur le Service</li>
                        <li>Tout autre sujet relatif au Service</li>
                    </ul>
                    
                    <div class="important-note">
                        <i class="fas fa-balance-scale me-2"></i>
                        Cette limitation de responsabilité s'applique dans toute la mesure permise par la loi dans votre juridiction.
                    </div>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">7. Paiements et facturation</h2>
                    <p>Pour les services payants :</p>
                    <ul>
                        <li>Les prix sont indiqués en euros et toutes taxes comprises</li>
                        <li>Les paiements sont dus immédiatement et sont non remboursables</li>
                        <li>Nous nous réservons le droit de modifier les prix avec un préavis de 30 jours</li>
                        <li>Les abonnements sont automatiquement renouvelés sauf annulation</li>
                        <li>Les retards de paiement peuvent entraîner la suspension du service</li>
                    </ul>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">8. Résiliation</h2>
                    <p>Nous pouvons résilier ou suspendre votre accès au Service immédiatement, sans préavis ni responsabilité, pour toute raison, y compris si vous violez les Conditions.</p>
                    
                    <p>En cas de résiliation :</p>
                    <ul>
                        <li>Votre droit d'utilisation du Service cessera immédiatement</li>
                        <li>Vous devez cesser toute utilisation du Service</li>
                        <li>Toutes les dispositions qui devraient survivre à la résiliation le resteront</li>
                    </ul>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">9. Modifications des conditions</h2>
                    <p>SecureAuth se réserve le droit, à sa seule discrétion, de modifier ou de remplacer ces Conditions à tout moment. Si une révision est importante, nous nous efforcerons de fournir un préavis d'au moins 30 jours avant l'entrée en vigueur des nouvelles conditions.</p>
                    
                    <p>En continuant à accéder ou à utiliser notre Service après l'entrée en vigueur de ces révisions, vous acceptez d'être lié par les conditions révisées.</p>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">10. Loi applicable</h2>
                    <p>Ces Conditions sont régies et interprétées conformément aux lois françaises, sans égard aux principes de conflits de lois.</p>
                    
                    <p>Tout litige découlant de ces Conditions ou lié au Service sera soumis à la compétence exclusive des tribunaux français.</p>
                </div>
                
                <div class="clause">
                    <h2 class="fw-bold mb-3">11. Contact</h2>
                    <p>Pour toute question concernant ces Conditions, veuillez nous contacter à :</p>
                    <address class="mb-3">
                        <strong>SecureAuth Legal Department</strong><br>
                        secure ville<br>
                        75000 Secure Ville<br>
                        Email : legal@secureauth.com<br>
                        Téléphone : +1 234 567 890
                    </address>
                </div>
                
                <div class="text-center mt-5">
                    <a href="privacy.php" class="btn btn-outline-primary me-3">
                        <i class="fas fa-file-contract me-2"></i>Politique de confidentialité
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
                const id = 'section-' + (index + 1);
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
                        <ol class="mb-0" id="summary-list"></ol>
                    </div>
                `;
                
                contentElement.insertBefore(summary, contentElement.firstChild);
                
                const summaryList = document.getElementById('summary-list');
                headings.forEach((heading, index) => {
                    const listItem = document.createElement('li');
                    const link = document.createElement('a');
                    link.href = '#section-' + (index + 1);
                    link.textContent = heading.textContent.replace('🔗', '');
                    link.className = 'text-decoration-none';
                    listItem.appendChild(link);
                    summaryList.appendChild(listItem);
                });
            }
        });
    </script>
</body>
</html>