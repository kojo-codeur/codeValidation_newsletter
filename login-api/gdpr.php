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
    <title>RGPD - SecureAuth</title>
    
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
        
        .gdpr-principle {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .gdpr-principle h5 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .right-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }
        
        .right-card h5 {
            color: #28a745;
            margin-bottom: 15px;
        }
        
        .compliance-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            margin: 5px;
        }
        
        .process-step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
        }
        
        .step-number {
            background: var(--gradient);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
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
            
            .process-step {
                flex-direction: column;
            }
            
            .step-number {
                margin-bottom: 10px;
                margin-right: 0;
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
                    <h1 class="display-4 fw-bold mb-4">Conformité RGPD</h1>
                    <p class="lead mb-0">Notre engagement pour la protection de vos données personnelles</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="legal-content">
                <div class="alert alert-success mb-5">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-2">SecureAuth est conforme au RGPD</h5>
                            <p class="mb-0">Nous respectons pleinement le Règlement Général sur la Protection des Données (RGPD) et la loi française Informatique et Libertés.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-4">Nos certifications et conformités</h2>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <span class="compliance-badge"><i class="fas fa-shield-alt me-1"></i> RGPD Compliant</span>
                        <span class="compliance-badge"><i class="fas fa-certificate me-1"></i> ISO 27001</span>
                        <span class="compliance-badge"><i class="fas fa-lock me-1"></i> SOC 2 Type II</span>
                        <span class="compliance-badge"><i class="fas fa-cloud me-1"></i> Privacy Shield</span>
                        <span class="compliance-badge"><i class="fas fa-file-contract me-1"></i> CNIL</span>
                    </div>
                </div>
                
                <h2 class="fw-bold mb-4">Les 7 principes du RGPD que nous respectons</h2>
                
                <div class="row mb-5">
                    <div class="col-md-6 mb-4">
                        <div class="gdpr-principle">
                            <h5><i class="fas fa-balance-scale me-2"></i>Licéité, loyauté et transparence</h5>
                            <p class="mb-0">Nous traitons vos données de manière légale, loyale et transparente. Toutes nos pratiques sont documentées et accessibles.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="gdpr-principle">
                            <h5><i class="fas fa-bullseye me-2"></i>Limitation des finalités</h5>
                            <p class="mb-0">Nous collectons les données uniquement pour des finalités spécifiques, explicites et légitimes.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="gdpr-principle">
                            <h5><i class="fas fa-database me-2"></i>Minimisation des données</h5>
                            <p class="mb-0">Nous ne collectons que les données strictement nécessaires à la réalisation de nos finalités.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="gdpr-principle">
                            <h5><i class="fas fa-check-circle me-2"></i>Exactitude des données</h5>
                            <p class="mb-0">Nous maintenons vos données exactes et à jour. Vous pouvez les corriger à tout moment.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="gdpr-principle">
                            <h5><i class="fas fa-hourglass-end me-2"></i>Limitation de la conservation</h5>
                            <p class="mb-0">Nous ne conservons vos données que le temps nécessaire à la réalisation des finalités.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="gdpr-principle">
                            <h5><i class="fas fa-shield-alt me-2"></i>Intégrité et confidentialité</h5>
                            <p class="mb-0">Nous protégeons vos données contre tout traitement non autorisé ou illicite.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="gdpr-principle">
                            <h5><i class="fas fa-user-check me-2"></i>Responsabilité</h5>
                            <p class="mb-0">Nous sommes responsables du respect de ces principes et en démontrons la conformité.</p>
                        </div>
                    </div>
                </div>
                
                <h2 class="fw-bold mb-4">Vos droits RGPD</h2>
                
                <div class="row mb-5">
                    <div class="col-md-6 mb-4">
                        <div class="right-card">
                            <h5><i class="fas fa-eye me-2"></i>Droit d'accès</h5>
                            <p>Vous pouvez obtenir la confirmation que nous traitons vos données et y accéder.</p>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#accessModal">
                                Exercer ce droit
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="right-card">
                            <h5><i class="fas fa-edit me-2"></i>Droit de rectification</h5>
                            <p>Vous pouvez faire rectifier vos données inexactes ou incomplètes.</p>
                            <a href="profile.php" class="btn btn-sm btn-outline-primary">
                                Modifier mes données
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="right-card">
                            <h5><i class="fas fa-trash-alt me-2"></i>Droit à l'effacement</h5>
                            <p>Vous pouvez demander l'effacement de vos données dans certains cas.</p>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                Demander l'effacement
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="right-card">
                            <h5><i class="fas fa-pause-circle me-2"></i>Droit à la limitation</h5>
                            <p>Vous pouvez demander la limitation du traitement de vos données.</p>
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#limitModal">
                                Limiter le traitement
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="right-card">
                            <h5><i class="fas fa-file-export me-2"></i>Droit à la portabilité</h5>
                            <p>Vous pouvez recevoir vos données dans un format structuré et lisible.</p>
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#portabilityModal">
                                Obtenir mes données
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="right-card">
                            <h5><i class="fas fa-ban me-2"></i>Droit d'opposition</h5>
                            <p>Vous pouvez vous opposer au traitement de vos données.</p>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#oppositionModal">
                                M'opposer au traitement
                            </button>
                        </div>
                    </div>
                </div>
                
                <h2 class="fw-bold mb-4">Comment exercer vos droits</h2>
                
                <div class="mb-5">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <div>
                            <h5>Contactez notre DPO</h5>
                            <p>Envoyez votre demande à notre Délégué à la Protection des Données : <a href="mailto:dpo@secureauth.com">dpo@secureauth.com</a></p>
                        </div>
                    </div>
                    
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <div>
                            <h5>Fournissez les informations nécessaires</h5>
                            <p>Précisez votre identité et le droit que vous souhaitez exercer. Pour les demandes d'accès, nous pourrons vous demander une pièce d'identité.</p>
                        </div>
                    </div>
                    
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <div>
                            <h5>Recevez notre réponse</h5>
                            <p>Nous vous répondrons dans un délai maximum d'un mois. Ce délai peut être prolongé de deux mois pour les demandes complexes.</p>
                        </div>
                    </div>
                    
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <div>
                            <h5>Suivi de votre demande</h5>
                            <p>Vous recevrez un numéro de suivi pour votre demande. Vous pourrez également suivre son avancement dans votre espace personnel.</p>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-2">Saisir la CNIL</h5>
                            <p class="mb-0">Si vous estimez que vos droits ne sont pas respectés, vous avez le droit d'introduire une réclamation auprès de la Commission Nationale de l'Informatique et des Libertés (CNIL).</p>
                            <a href="https://www.cnil.fr" target="_blank" class="btn btn-outline-primary btn-sm mt-2">
                                <i class="fas fa-external-link-alt me-1"></i>Site de la CNIL
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <a href="privacy.php" class="btn btn-outline-primary me-3">
                        <i class="fas fa-file-contract me-2"></i>Politique de confidentialité
                    </a>
                    <a href="cookies.php" class="btn btn-outline-primary me-3">
                        <i class="fas fa-cookie me-2"></i>Politique des cookies
                    </a>
                    <a href="contact.php" class="btn btn-gradient">
                        <i class="fas fa-headset me-2"></i>Contactez notre DPO
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="accessModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-eye me-2"></i>Droit d'accès</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Pour exercer votre droit d'accès, veuillez nous contacter à <a href="mailto:dpo@secureauth.com">dpo@secureauth.com</a> en précisant :</p>
                    <ul>
                        <li>Votre nom et prénom</li>
                        <li>Votre adresse email associée au compte</li>
                        <li>Une copie de votre pièce d'identité (pour vérification)</li>
                    </ul>
                    <p>Nous vous répondrons dans un délai maximum d'un mois.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <a href="mailto:dpo@secureauth.com" class="btn btn-primary">
                        <i class="fas fa-envelope me-2"></i>Envoyer un email
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-trash-alt me-2"></i>Droit à l'effacement</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Vous pouvez demander l'effacement de vos données dans les cas suivants :</p>
                    <ul>
                        <li>Les données ne sont plus nécessaires</li>
                        <li>Vous retirez votre consentement</li>
                        <li>Vous vous opposez au traitement</li>
                        <li>Les données ont été traitées illicitement</li>
                    </ul>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Certaines données doivent être conservées pour des obligations légales (facturation, etc.).
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <a href="profile.php?action=delete_account" class="btn btn-danger">
                        <i class="fas fa-user-slash me-2"></i>Supprimer mon compte
                    </a>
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
            const headings = document.querySelectorAll('h2.fw-bold');
            headings.forEach((heading, index) => {
                const id = 'gdpr-section-' + (index + 1);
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
            
            document.querySelectorAll('.right-card, .gdpr-principle').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
            
            const modals = ['accessModal', 'deleteModal', 'portabilityModal', 'limitModal', 'oppositionModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.addEventListener('shown.bs.modal', function() {
                        console.log('Modal RGPD ouvert : ' + modalId);
                    });
                }
            });
            
            const contentElement = document.querySelector('.legal-content');
            if (contentElement && headings.length > 0) {
                const summary = document.createElement('div');
                summary.className = 'card mb-5';
                summary.innerHTML = `
                    <div class="card-header bg-gradient text-white">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Sommaire RGPD</h5>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0" id="gdpr-summary"></ol>
                    </div>
                `;
                
                contentElement.insertBefore(summary, contentElement.querySelector('.alert-success'));
                
                const summaryList = document.getElementById('gdpr-summary');
                headings.forEach((heading, index) => {
                    const listItem = document.createElement('li');
                    const link = document.createElement('a');
                    link.href = '#gdpr-section-' + (index + 1);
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