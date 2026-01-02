<?php
return [
    // Navigation
    'home' => 'Home',
    'features' => 'Features',
    'blog' => 'Blog',
    'pricing' => 'Pricing',
    'dashboard' => 'Dashboard',
    'profile' => 'Profile',
    'admin_panel' => 'Admin Panel',
    'logout' => 'Logout',
    'login' => 'Login',
    'register' => 'Register',
    
    // Hero section
    'hero_title' => 'Secure',
    'hero_highlight' => 'Authentication',
    'hero_description' => 'Protect your accounts with our advanced authentication system. Email validation, secure password management, and personalized dashboard.',
    
    // Stats
    'verified_users' => 'Verified Users',
    'today_logins' => 'Today Logins',
    'uptime' => 'Uptime',
    
    // Buttons
    'get_started' => 'Get Started Free',
    'watch_demo' => 'Watch Demo',
    'learn_more' => 'Learn More',
    'view_all' => 'View All',
    'read_more' => 'Read More',
    'start_free_trial' => 'Start Free Trial',
    'contact_sales' => 'Contact Sales',
    
    // Features
    'features_title' => 'Main',
    'features_highlight' => 'Features',
    'features_description' => 'Discover why SecureAuth is the most reliable authentication solution',
    
    'advanced_features' => 'Advanced Features',
    'advanced_features_desc' => 'Powerful tools for maximum security',
    
    'features' => [
        [
            'icon' => 'fas fa-envelope',
            'title' => 'Email Validation',
            'description' => '6-digit verification code sent by email to secure your registration.',
            'points' => [
                'Two-factor authentication',
                'Anti-spam protection',
                'Instant notifications'
            ]
        ],
        [
            'icon' => 'fas fa-key',
            'title' => 'Password Management',
            'description' => 'Secure reset with temporary tokens and confirmation emails.',
            'points' => [
                'AES-256 encryption',
                'Temporary tokens',
                'Change history'
            ]
        ],
        [
            'icon' => 'fas fa-tachometer-alt',
            'title' => 'Dashboard',
            'description' => 'Intuitive user interface to manage your account and preferences.',
            'points' => [
                'Real-time statistics',
                'Activity log',
                'Multi-account management'
            ]
        ]
    ],
    
    'advanced_features' => [
        [
            'icon' => 'fas fa-shield-alt',
            'title' => 'DDoS Protection',
            'desc' => 'Attack protection'
        ],
        [
            'icon' => 'fas fa-bolt',
            'title' => 'High Performance',
            'desc' => 'Response time < 100ms'
        ],
        [
            'icon' => 'fas fa-sync-alt',
            'title' => 'Auto Backup',
            'desc' => 'Automatic backup'
        ],
        [
            'icon' => 'fas fa-headset',
            'title' => '24/7 Support',
            'desc' => 'Permanent assistance'
        ],
        [
            'icon' => 'fas fa-mobile-alt',
            'title' => 'Mobile Ready',
            'desc' => 'Mobile application'
        ],
        [
            'icon' => 'fas fa-chart-line',
            'title' => 'Analytics',
            'desc' => 'Detailed statistics'
        ],
        [
            'icon' => 'fas fa-lock',
            'title' => '2FA',
            'desc' => 'Two-factor auth'
        ],
        [
            'icon' => 'fas fa-cloud',
            'title' => 'Cloud',
            'desc' => 'Cloud hosting'
        ]
    ],
    
    // Blog
    'recent_posts' => 'Recent Posts',
    'recent_posts_desc' => 'Discover our latest security articles',
    
    // Newsletter
    'newsletter_title' => 'Stay Informed',
    'newsletter_description' => 'Subscribe to our newsletter to receive the latest security news, tips, and exclusive offers.',
    'email_placeholder' => 'Your email address',
    'email_invalid' => 'Please enter a valid email address',
    'privacy_agreement' => 'I accept the privacy policy',
    'subscribe' => 'Subscribe',
    
    // Testimonials
    'testimonials_title' => 'What Our Users Say',
    'testimonials_desc' => 'Discover testimonials from our satisfied customers',
    
    'testimonials' => [
        [
            'author' => 'John Smith',
            'position' => 'CTO, TechCorp',
            'content' => 'The security provided by SecureAuth is exceptional. My team is impressed by the ease of use.',
            'rating' => 5
        ],
        [
            'author' => 'Mary Johnson',
            'position' => 'Security Manager',
            'content' => 'The two-factor authentication features have significantly improved our company\'s security.',
            'rating' => 4.5
        ],
        [
            'author' => 'Peter Wilson',
            'position' => 'Freelance Developer',
            'content' => 'The API is well documented and integration was very simple. Highly recommended!',
            'rating' => 5
        ]
    ],
    
    // CTA
    'cta_title' => 'Ready to secure your applications?',
    'cta_description' => 'Join thousands of businesses that trust SecureAuth to protect their data.',
    'no_credit_card' => 'No credit card required • 30-day trial',
    
    // Footer
    'security_auth' => 'Security & Authentication',
    'footer_description' => 'The most reliable authentication solution to protect your data and users.',
    
    'contact' => 'Contact',
    'email' => 'Email',
    'phone' => 'Phone',
    'address' => 'Address',
    
    'footer_columns' => [
        [
            'title' => 'Navigation',
            'links' => [
                ['url' => 'index.php', 'text' => 'Home', 'icon' => 'fas fa-home'],
                ['url' => 'features.php', 'text' => 'Features', 'icon' => 'fas fa-star'],
                ['url' => 'pricing.php', 'text' => 'Pricing', 'icon' => 'fas fa-tag'],
                ['url' => 'contact.php', 'text' => 'Contact', 'icon' => 'fas fa-envelope']
            ]
        ],
        [
            'title' => 'Legal',
            'links' => [
                ['url' => 'privacy.php', 'text' => 'Privacy'],
                ['url' => 'terms.php', 'text' => 'Terms'],
                ['url' => 'cookies.php', 'text' => 'Cookies'],
                ['url' => 'gdpr.php', 'text' => 'GDPR']
            ]
        ],
        [
            'title' => 'Resources',
            'links' => [
                ['url' => 'docs.php', 'text' => 'Documentation'],
                ['url' => 'api.php', 'text' => 'API'],
                ['url' => 'blog.php', 'text' => 'Blog'],
                ['url' => 'help.php', 'text' => 'Help']
            ]
        ]
    ],
    
    'all_rights_reserved' => 'All rights reserved.',
    'privacy_policy' => 'Privacy Policy',
    'terms_of_service' => 'Terms of Service',
    'cookie_policy' => 'Cookie Policy',
    'back_to_top' => 'Back to top',
    
    // Social links
    'social_links' => [
        ['name' => 'YouTube', 'url' => 'https://www.youtube.com/@kojo-codeur', 'icon' => 'fab fa-youtube'],
        ['name' => 'Facebook', 'url' => '#', 'icon' => 'fab fa-facebook'],
        ['name' => 'LinkedIn', 'url' => '#', 'icon' => 'fab fa-linkedin'],
        ['name' => 'GitHub', 'url' => '#', 'icon' => 'fab fa-github'],
        ['name' => 'Twitter', 'url' => '#', 'icon' => 'fab fa-twitter']
    ],
    
    // Cookies
    'cookie_message' => 'We use cookies to improve your experience. By continuing, you accept our use of cookies.',
    'accept' => 'Accept',
    'reject' => 'Reject',
    
    // Accessibility
    'skip_to_content' => 'Skip to main content',
    
    // Language names
    'language_names' => [
        'fr' => 'Français',
        'en' => 'English',
        'es' => 'Español'
    ]
];
?>