<?php
return [
    // Navigation
    'home' => 'Inicio',
    'features' => 'Características',
    'blog' => 'Blog',
    'pricing' => 'Precios',
    'dashboard' => 'Panel',
    'profile' => 'Perfil',
    'admin_panel' => 'Panel Admin',
    'logout' => 'Cerrar sesión',
    'login' => 'Iniciar sesión',
    'register' => 'Registrarse',
    
    // Hero section
    'hero_title' => 'Autenticación',
    'hero_highlight' => 'Segura',
    'hero_description' => 'Protege tus cuentas con nuestro sistema de autenticación avanzado. Validación por email, gestión segura de contraseñas y panel personalizado.',
    
    // Stats
    'verified_users' => 'Usuarios verificados',
    'today_logins' => 'Inicios hoy',
    'uptime' => 'Disponibilidad',
    
    // Buttons
    'get_started' => 'Comenzar gratis',
    'watch_demo' => 'Ver demo',
    'learn_more' => 'Saber más',
    'view_all' => 'Ver todo',
    'read_more' => 'Leer más',
    'start_free_trial' => 'Comenzar prueba gratis',
    'contact_sales' => 'Contactar ventas',
    
    // Features
    'features_title' => 'Características',
    'features_highlight' => 'Principales',
    'features_description' => 'Descubre por qué SecureAuth es la solución de autenticación más confiable',
    
    'advanced_features' => 'Características Avanzadas',
    'advanced_features_desc' => 'Herramientas poderosas para máxima seguridad',
    
    'features' => [
        [
            'icon' => 'fas fa-envelope',
            'title' => 'Validación por Email',
            'description' => 'Código de verificación de 6 dígitos enviado por email para asegurar tu registro.',
            'points' => [
                'Autenticación de dos factores',
                'Protección anti-spam',
                'Notificaciones instantáneas'
            ]
        ],
        [
            'icon' => 'fas fa-key',
            'title' => 'Gestión de Contraseñas',
            'description' => 'Restablecimiento seguro con tokens temporales y emails de confirmación.',
            'points' => [
                'Cifrado AES-256',
                'Tokens temporales',
                'Historial de cambios'
            ]
        ],
        [
            'icon' => 'fas fa-tachometer-alt',
            'title' => 'Panel de Control',
            'description' => 'Interfaz de usuario intuitiva para gestionar tu cuenta y preferencias.',
            'points' => [
                'Estadísticas en tiempo real',
                'Registro de actividad',
                'Gestión multi-cuentas'
            ]
        ]
    ],
    
    'advanced_features' => [
        [
            'icon' => 'fas fa-shield-alt',
            'title' => 'Protección DDoS',
            'desc' => 'Protección contra ataques'
        ],
        [
            'icon' => 'fas fa-bolt',
            'title' => 'Alto Rendimiento',
            'desc' => 'Tiempo respuesta < 100ms'
        ],
        [
            'icon' => 'fas fa-sync-alt',
            'title' => 'Backup Auto',
            'desc' => 'Copia automática'
        ],
        [
            'icon' => 'fas fa-headset',
            'title' => 'Soporte 24/7',
            'desc' => 'Asistencia permanente'
        ],
        [
            'icon' => 'fas fa-mobile-alt',
            'title' => 'Móvil Listo',
            'desc' => 'Aplicación móvil'
        ],
        [
            'icon' => 'fas fa-chart-line',
            'title' => 'Analytics',
            'desc' => 'Estadísticas detalladas'
        ],
        [
            'icon' => 'fas fa-lock',
            'title' => '2FA',
            'desc' => 'Autenticación dos factores'
        ],
        [
            'icon' => 'fas fa-cloud',
            'title' => 'Nube',
            'desc' => 'Alojamiento en nube'
        ]
    ],
    
    // Blog
    'recent_posts' => 'Publicaciones Recientes',
    'recent_posts_desc' => 'Descubre nuestros últimos artículos de seguridad',
    
    // Newsletter
    'newsletter_title' => 'Mantente Informado',
    'newsletter_description' => 'Suscríbete a nuestro boletín para recibir las últimas noticias de seguridad, consejos y ofertas exclusivas.',
    'email_placeholder' => 'Tu dirección de email',
    'email_invalid' => 'Por favor ingresa un email válido',
    'privacy_agreement' => 'Acepto la política de privacidad',
    'subscribe' => 'Suscribirse',
    
    // Testimonials
    'testimonials_title' => 'Lo que dicen nuestros usuarios',
    'testimonials_desc' => 'Descubre testimonios de nuestros clientes satisfechos',
    
    'testimonials' => [
        [
            'author' => 'Juan Pérez',
            'position' => 'CTO, TechCorp',
            'content' => 'La seguridad ofrecida por SecureAuth es excepcional. Mi equipo está impresionado por la facilidad de uso.',
            'rating' => 5
        ],
        [
            'author' => 'María García',
            'position' => 'Gerente de Seguridad',
            'content' => 'Las características de autenticación de dos factores han mejorado significativamente la seguridad de nuestra empresa.',
            'rating' => 4.5
        ],
        [
            'author' => 'Pedro López',
            'position' => 'Desarrollador freelance',
            'content' => 'La API está bien documentada y la integración fue muy simple. ¡Muy recomendado!',
            'rating' => 5
        ]
    ],
    
    // CTA
    'cta_title' => '¿Listo para proteger tus aplicaciones?',
    'cta_description' => 'Únete a miles de empresas que confían en SecureAuth para proteger sus datos.',
    'no_credit_card' => 'Sin tarjeta de crédito • Prueba de 30 días',
    
    // Footer
    'security_auth' => 'Seguridad y Autenticación',
    'footer_description' => 'La solución de autenticación más confiable para proteger tus datos y usuarios.',
    
    'contact' => 'Contacto',
    'email' => 'Email',
    'phone' => 'Teléfono',
    'address' => 'Dirección',
    
    'footer_columns' => [
        [
            'title' => 'Navegación',
            'links' => [
                ['url' => 'index.php', 'text' => 'Inicio', 'icon' => 'fas fa-home'],
                ['url' => 'features.php', 'text' => 'Características', 'icon' => 'fas fa-star'],
                ['url' => 'pricing.php', 'text' => 'Precios', 'icon' => 'fas fa-tag'],
                ['url' => 'contact.php', 'text' => 'Contacto', 'icon' => 'fas fa-envelope']
            ]
        ],
        [
            'title' => 'Legal',
            'links' => [
                ['url' => 'privacy.php', 'text' => 'Privacidad'],
                ['url' => 'terms.php', 'text' => 'Términos'],
                ['url' => 'cookies.php', 'text' => 'Cookies'],
                ['url' => 'gdpr.php', 'text' => 'RGPD']
            ]
        ],
        [
            'title' => 'Recursos',
            'links' => [
                ['url' => 'docs.php', 'text' => 'Documentación'],
                ['url' => 'api.php', 'text' => 'API'],
                ['url' => 'blog.php', 'text' => 'Blog'],
                ['url' => 'help.php', 'text' => 'Ayuda']
            ]
        ]
    ],
    
    'all_rights_reserved' => 'Todos los derechos reservados.',
    'privacy_policy' => 'Política de privacidad',
    'terms_of_service' => 'Términos de servicio',
    'cookie_policy' => 'Política de cookies',
    'back_to_top' => 'Volver arriba',
    
    // Social links
    'social_links' => [
        ['name' => 'YouTube', 'url' => 'https://www.youtube.com/@kojo-codeur', 'icon' => 'fab fa-youtube'],
        ['name' => 'Facebook', 'url' => '#', 'icon' => 'fab fa-facebook'],
        ['name' => 'LinkedIn', 'url' => '#', 'icon' => 'fab fa-linkedin'],
        ['name' => 'GitHub', 'url' => '#', 'icon' => 'fab fa-github'],
        ['name' => 'Twitter', 'url' => '#', 'icon' => 'fab fa-twitter']
    ],
    
    // Cookies
    'cookie_message' => 'Usamos cookies para mejorar tu experiencia. Al continuar, aceptas nuestro uso de cookies.',
    'accept' => 'Aceptar',
    'reject' => 'Rechazar',
    
    // Accessibility
    'skip_to_content' => 'Ir al contenido principal',
    
    // Language names
    'language_names' => [
        'fr' => 'Français',
        'en' => 'English',
        'es' => 'Español'
    ]
];
?>