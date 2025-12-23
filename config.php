<?php
/**
 * Grafionyx Studio - Configuration File
 * Centralized configuration for the website
 */

// ========================================
// General Settings
// ========================================

define('SITE_NAME', 'Grafionyx Studio');
define('SITE_URL', 'https://grafionyx.com'); // Change to your domain
define('SITE_DESCRIPTION', 'Professional Digital Marketing, Graphic Design, UI/UX, App & Web Development Services');

// ========================================
// Contact Information
// ========================================

define('CONTACT_EMAIL', 'info@grafionyx.com');
define('CONTACT_PHONE', '+1 (234) 567-890');
define('CONTACT_ADDRESS', '123 Digital Avenue, Tech City, TC 12345');
define('CONTACT_ADDRESS_FULL', '123 Digital Avenue<br>Tech City, TC 12345');

// Contact form settings
define('CONTACT_FORM_TO_EMAIL', 'info@grafionyx.com');
define('CONTACT_FORM_FROM_EMAIL', 'noreply@grafionyx.com');
define('CONTACT_FORM_LOG_FILE', __DIR__ . '/logs/contact_submissions.log');

// ========================================
// Social Media Links
// ========================================

$SOCIAL_MEDIA = [
    'facebook' => 'https://facebook.com/grafionyx',
    'twitter' => 'https://twitter.com/grafionyx',
    'linkedin' => 'https://linkedin.com/company/grafionyx',
    'instagram' => 'https://instagram.com/grafionyx'
];

// ========================================
// Business Information
// ========================================

define('BUSINESS_NAME', 'Grafionyx Studio');
define('BUSINESS_ESTABLISHED', 2015);
define('BUSINESS_EMPLOYEES', 25);

// Business Statistics
$BUSINESS_STATS = [
    [
        'number' => 500,
        'label' => 'Projects Completed',
        'icon' => '📊'
    ],
    [
        'number' => 200,
        'label' => 'Happy Clients',
        'icon' => '😊'
    ],
    [
        'number' => 10,
        'label' => 'Years Experience',
        'icon' => '⭐'
    ]
];

// ========================================
// Services
// ========================================

$SERVICES = [
    [
        'id' => 'digital-marketing',
        'title' => 'Digital Marketing',
        'icon' => '📊',
        'description' => 'Boost your online presence with our strategic digital marketing services. We create data-driven campaigns that increase visibility, engagement, and conversions across all digital channels.',
        'features' => [
            'SEO Optimization',
            'Social Media Marketing',
            'Content Marketing',
            'PPC Advertising'
        ]
    ],
    [
        'id' => 'graphic-design',
        'title' => 'Graphic Design',
        'icon' => '🎨',
        'description' => 'Create stunning visual content that captures attention and communicates your brand message effectively. Our designers craft unique, memorable designs that resonate with your audience.',
        'features' => [
            'Logo Design',
            'Brand Identity',
            'Print Design',
            'Packaging Design'
        ]
    ],
    [
        'id' => 'uiux-design',
        'title' => 'UI/UX Design',
        'icon' => '🎯',
        'description' => 'Design intuitive and beautiful user experiences that delight users. We focus on user-centered design principles to create interfaces that are both functional and visually appealing.',
        'features' => [
            'User Research',
            'Wireframing',
            'Prototyping',
            'Usability Testing'
        ]
    ],
    [
        'id' => 'mobile-app',
        'title' => 'Mobile App Development',
        'icon' => '📱',
        'description' => 'Build powerful, scalable mobile applications that engage users and drive business growth. We develop native and cross-platform apps that deliver exceptional performance.',
        'features' => [
            'iOS Development',
            'Android Development',
            'Cross-Platform Apps',
            'App Maintenance'
        ]
    ],
    [
        'id' => 'web-development',
        'title' => 'Website Development',
        'icon' => '🌐',
        'description' => 'Create responsive, fast-loading websites that convert visitors into customers. We build modern web solutions using the latest technologies and best practices.',
        'features' => [
            'Responsive Design',
            'E-Commerce Solutions',
            'CMS Development',
            'Web Optimization'
        ]
    ],
    [
        'id' => 'branding',
        'title' => 'Branding Strategy',
        'icon' => '✨',
        'description' => 'Build a strong, consistent brand identity that stands out in the market. We develop comprehensive branding strategies that reflect your values and resonate with your target audience.',
        'features' => [
            'Brand Strategy',
            'Visual Identity',
            'Brand Guidelines',
            'Messaging'
        ]
    ]
];

// ========================================
// Why Choose Us Features
// ========================================

$WHY_CHOOSE_US = [
    [
        'title' => 'Proven Track Record',
        'description' => 'With over a decade of experience, we\'ve successfully delivered 500+ projects for diverse clients worldwide.',
        'icon' => '🚀'
    ],
    [
        'title' => 'Expert Team',
        'description' => 'Our talented team of designers, developers, and strategists are dedicated to excellence and innovation.',
        'icon' => '👥'
    ],
    [
        'title' => 'Fast Turnaround',
        'description' => 'We work efficiently without compromising quality, delivering projects on time and within budget.',
        'icon' => '⚡'
    ],
    [
        'title' => 'Custom Solutions',
        'description' => 'Every project is unique. We create customized solutions tailored to your specific business needs.',
        'icon' => '🔍'
    ],
    [
        'title' => 'Results-Driven',
        'description' => 'We focus on measurable outcomes, helping you achieve your business goals through data-driven strategies.',
        'icon' => '📈'
    ],
    [
        'title' => 'Long-Term Partnership',
        'description' => 'We build lasting relationships with our clients, providing ongoing support and strategic guidance.',
        'icon' => '🤝'
    ]
];

// ========================================
// Page Metadata
// ========================================

$META_TAGS = [
    'title' => 'Grafionyx Studio - Professional Digital Agency',
    'description' => 'Transform your vision into reality with our expert digital services including marketing, design, development, and branding.',
    'keywords' => 'Digital Marketing, Graphic Design, UI/UX Design, Mobile App Development, Website Development, Branding',
    'author' => 'Grafionyx Studio',
    'og_title' => 'Grafionyx Studio - Creative Digital Agency',
    'og_description' => 'Professional digital services for modern businesses',
    'og_type' => 'website',
    'theme_color' => '#1a1a2e'
];

// ========================================
// Performance Settings
// ========================================

define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600); // 1 hour in seconds
define('MINIFY_CSS', false); // Enable in production
define('MINIFY_JS', false); // Enable in production

// ========================================
// Form Settings
// ========================================

define('FORM_VALIDATION_MIN_MESSAGE_LENGTH', 10);
define('FORM_VALIDATION_MAX_MESSAGE_LENGTH', 5000);
define('FORM_VALIDATION_MIN_NAME_LENGTH', 2);
define('FORM_VALIDATION_MAX_NAME_LENGTH', 100);

// ========================================
// Email Settings
// ========================================

define('EMAIL_FROM_NAME', 'Grafionyx Studio');
define('EMAIL_REPLY_TO', CONTACT_EMAIL);
define('EMAIL_FOOTER_TEXT', '© ' . date('Y') . ' Grafionyx Studio. All rights reserved.');

// ========================================
// Security Settings
// ========================================

// Rate limiting for contact form (in requests per hour)
define('CONTACT_FORM_RATE_LIMIT', 5);

// Enable security headers
define('ENABLE_SECURITY_HEADERS', true);

// ========================================
// Analytics & Tracking
// ========================================

// Google Analytics ID (optional)
define('GOOGLE_ANALYTICS_ID', 'UA-XXXXXXXXX-X');

// ========================================
// Timezone
// ========================================

define('TIMEZONE', 'America/New_York');
date_default_timezone_set(TIMEZONE);

// ========================================
// Helper Functions
// ========================================

/**
 * Get social media links
 */
function getSocialMedia() {
    global $SOCIAL_MEDIA;
    return $SOCIAL_MEDIA;
}

/**
 * Get services
 */
function getServices() {
    global $SERVICES;
    return $SERVICES;
}

/**
 * Get why choose us features
 */
function getWhyChooseUs() {
    global $WHY_CHOOSE_US;
    return $WHY_CHOOSE_US;
}

/**
 * Get business stats
 */
function getBusinessStats() {
    global $BUSINESS_STATS;
    return $BUSINESS_STATS;
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Format date
 */
function formatDate($date, $format = 'F j, Y') {
    return date($format, strtotime($date));
}

/**
 * Get current year
 */
function getCurrentYear() {
    return date('Y');
}

?>
