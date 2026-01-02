<?php
return [
    // Navigation
    'home' => 'Accueil',
    'features' => 'Fonctionnalités',
    'blog' => 'Blog',
    'pricing' => 'Tarifs',
    'dashboard' => 'Tableau de bord',
    'profile' => 'Profil',
    'admin_panel' => 'Panneau Admin',
    'logout' => 'Déconnexion',
    'login' => 'Connexion',
    'register' => 'S\'inscrire',
    
    // Hero section
    'hero_title' => 'Authentification',
    'hero_highlight' => 'Sécurisée',
    'hero_description' => 'Protégez vos comptes avec notre système d\'authentification avancé. Validation par email, gestion sécurisée des mots de passe et tableau de bord personnalisé.',
    
    // Stats
    'verified_users' => 'Utilisateurs vérifiés',
    'today_logins' => 'Connexions aujourd\'hui',
    'uptime' => 'Disponibilité',
    
    // Buttons
    'get_started' => 'Commencer gratuitement',
    'watch_demo' => 'Voir la démo',
    'learn_more' => 'En savoir plus',
    'view_all' => 'Voir tout',
    'read_more' => 'Lire la suite',
    'start_free_trial' => 'Commencer l\'essai gratuit',
    'contact_sales' => 'Contact commercial',
    
    // Features
    'features_title' => 'Fonctionnalités',
    'features_highlight' => 'Principales',
    'features_description' => 'Découvrez pourquoi SecureAuth est la solution d\'authentification la plus fiable',
    
    'advanced_features' => 'Fonctionnalités Avancées',
    'advanced_features_desc' => 'Des outils puissants pour une sécurité maximale',
    
    'features' => [
        [
            'icon' => 'fas fa-envelope',
            'title' => 'Validation par Email',
            'description' => 'Code de vérification à 6 chiffres envoyé par email pour sécuriser votre inscription.',
            'points' => [
                'Double authentification',
                'Protection anti-spam',
                'Notifications instantanées'
            ]
        ],
        [
            'icon' => 'fas fa-key',
            'title' => 'Gestion des Mots de Passe',
            'description' => 'Réinitialisation sécurisée avec tokens temporaires et emails de confirmation.',
            'points' => [
                'Chiffrement AES-256',
                'Tokens temporaires',
                'Historique des changements'
            ]
        ],
        [
            'icon' => 'fas fa-tachometer-alt',
            'title' => 'Tableau de Bord',
            'description' => 'Interface utilisateur intuitive pour gérer votre compte et vos préférences.',
            'points' => [
                'Statistiques en temps réel',
                'Journal d\'activité',
                'Gestion multi-comptes'
            ]
        ]
    ],
    
    'advanced_features' => [
        [
            'icon' => 'fas fa-shield-alt',
            'title' => 'Protection DDoS',
            'desc' => 'Protection contre les attaques'
        ],
        [
            'icon' => 'fas fa-bolt',
            'title' => 'Haute Performance',
            'desc' => 'Temps de réponse < 100ms'
        ],
        [
            'icon' => 'fas fa-sync-alt',
            'title' => 'Backup Auto',
            'desc' => 'Sauvegarde automatique'
        ],
        [
            'icon' => 'fas fa-headset',
            'title' => 'Support 24/7',
            'desc' => 'Assistance permanente'
        ],
        [
            'icon' => 'fas fa-mobile-alt',
            'title' => 'Mobile Ready',
            'desc' => 'Application mobile'
        ],
        [
            'icon' => 'fas fa-chart-line',
            'title' => 'Analytics',
            'desc' => 'Statistiques détaillées'
        ],
        [
            'icon' => 'fas fa-lock',
            'title' => '2FA',
            'desc' => 'Double authentification'
        ],
        [
            'icon' => 'fas fa-cloud',
            'title' => 'Cloud',
            'desc' => 'Hébergement cloud'
        ]
    ],
    
    // Blog
    'recent_posts' => 'Articles Récents',
    'recent_posts_desc' => 'Découvrez nos derniers articles sur la sécurité',
    
    // Newsletter
    'newsletter_title' => 'Restez Informé',
    'newsletter_description' => 'Abonnez-vous à notre newsletter pour recevoir les dernières actualités sur la sécurité, des conseils et des offres exclusives.',
    'email_placeholder' => 'Votre adresse email',
    'email_invalid' => 'Veuillez entrer une adresse email valide',
    'privacy_agreement' => 'J\'accepte la politique de confidentialité',
    'subscribe' => 'S\'abonner',
    
    // Testimonials
    'testimonials_title' => 'Ce que disent nos utilisateurs',
    'testimonials_desc' => 'Découvrez les témoignages de nos clients satisfaits',
    
    'testimonials' => [
        [
            'author' => 'Jean Dupont',
            'position' => 'CTO, TechCorp',
            'content' => 'La sécurité offerte par SecureAuth est exceptionnelle. Mon équipe est impressionnée par la facilité d\'utilisation.',
            'rating' => 5
        ],
        [
            'author' => 'Marie Simon',
            'position' => 'Responsable sécurité',
            'content' => 'Les fonctionnalités de double authentification ont considérablement amélioré la sécurité de notre entreprise.',
            'rating' => 4.5
        ],
        [
            'author' => 'Pierre Leroy',
            'position' => 'Développeur freelance',
            'content' => 'L\'API est bien documentée et l\'intégration a été très simple. Je recommande vivement !',
            'rating' => 5
        ]
    ],
    
    // CTA
    'cta_title' => 'Prêt à sécuriser vos applications ?',
    'cta_description' => 'Rejoignez des milliers d\'entreprises qui font confiance à SecureAuth pour protéger leurs données.',
    'no_credit_card' => 'Aucune carte bancaire requise • Essai de 30 jours',
    
    // Footer
    'security_auth' => 'Sécurité et Authentification',
    'footer_description' => 'La solution d\'authentification la plus fiable pour protéger vos données et vos utilisateurs.',
    
    'contact' => 'Contact',
    'email' => 'Email',
    'phone' => 'Téléphone',
    'address' => 'Adresse',
    
    'footer_columns' => [
        [
            'title' => 'Navigation',
            'links' => [
                ['url' => 'index.php', 'text' => 'Accueil', 'icon' => 'fas fa-home'],
                ['url' => 'features.php', 'text' => 'Fonctionnalités', 'icon' => 'fas fa-star'],
                ['url' => 'pricing.php', 'text' => 'Tarifs', 'icon' => 'fas fa-tag'],
                ['url' => 'contact.php', 'text' => 'Contact', 'icon' => 'fas fa-envelope']
            ]
        ],
        [
            'title' => 'Légal',
            'links' => [
                ['url' => 'privacy.php', 'text' => 'Confidentialité'],
                ['url' => 'terms.php', 'text' => 'Conditions'],
                ['url' => 'cookies.php', 'text' => 'Cookies'],
                ['url' => 'gdpr.php', 'text' => 'RGPD']
            ]
        ],
        [
            'title' => 'Ressources',
            'links' => [
                ['url' => 'docs.php', 'text' => 'Documentation'],
                ['url' => 'api.php', 'text' => 'API'],
                ['url' => 'blog.php', 'text' => 'Blog'],
                ['url' => 'help.php', 'text' => 'Aide']
            ]
        ]
    ],
    
    'all_rights_reserved' => 'Tous droits réservés.',
    'privacy_policy' => 'Politique de confidentialité',
    'terms_of_service' => 'Conditions d\'utilisation',
    'cookie_policy' => 'Politique des cookies',
    'back_to_top' => 'Retour en haut',
    
    // Social links
    'social_links' => [
        ['name' => 'YouTube', 'url' => 'https://www.youtube.com/@kojo-codeur', 'icon' => 'fab fa-youtube'],
        ['name' => 'Facebook', 'url' => '#', 'icon' => 'fab fa-facebook'],
        ['name' => 'LinkedIn', 'url' => '#', 'icon' => 'fab fa-linkedin'],
        ['name' => 'GitHub', 'url' => '#', 'icon' => 'fab fa-github'],
        ['name' => 'Twitter', 'url' => '#', 'icon' => 'fab fa-twitter']
    ],
    
    // Cookies
    'cookie_message' => 'Nous utilisons des cookies pour améliorer votre expérience. En continuant, vous acceptez notre utilisation des cookies.',
    'accept' => 'Accepter',
    'reject' => 'Refuser',
    
    // Accessibility
    'skip_to_content' => 'Aller au contenu principal',
    
    // Language names
    'language_names' => [
        'fr' => 'Français',
        'en' => 'English',
        'es' => 'Español'
    ]
];
?>