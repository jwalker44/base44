<?php
/** 
 * For more info: https://developer.wordpress.org/themes/basics/theme-functions/
 *
 */			
	
/** Core Functions */
//require_once get_template_directory() . '/inc/kicore.php';  

/** Enqueue Scripts & Styles */
require_once get_template_directory() . '/inc/enqueue.php';

/** Block Styles */
require_once get_template_directory() . '/inc/blocks.php';

/** Post Types & Classes */
//require_once get_template_directory() . '/inc/post-types-and-classes.php';  


// FIX ME - adding classes to bootstrap navigation items.
function add_custom_menu_classes($classes, $item, $args) {
    $classes[] = 'nav-item';
    return $classes;
}
add_filter('nav_menu_css_class', 'add_custom_menu_classes', 10, 3);
function add_custom_menu_link_class($atts, $item, $args) {
    $atts['class'] = 'nav-link';
    return $atts;
}
add_filter('nav_menu_link_attributes', 'add_custom_menu_link_class', 10, 3);

/**
 * Register custom List block styles.
 */
function base44_register_list_block_styles() {
	register_block_style(
		'core/list',
		array(
			'name'  => 'boxes',
			'label' => __( 'Boxes', 'base44' ),
		)
	);
}
add_action( 'init', 'base44_register_list_block_styles' );


// title tag in header
add_theme_support('title-tag');

// business schema- fix me finish
function base44_local_business_schema() {

    if ( ! is_front_page() ) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'ProfessionalService',
        '@id'      => 'https://base44creative.com/#localbusiness',
        'name'     => 'base44 creative',
        'url'      => 'https://base44creative.com/',
        'description' => 'WordPress hosting, website maintenance, web design, development, and graphic design for small businesses in Durham, Raleigh, Chapel Hill, and the surrounding Triangle area.',
        'email'    => 'base44creative@gmail.com',
        'logo'     => [
            '@type' => 'ImageObject',
            'url'   => 'https://base44creative.com/wp-content/uploads/2026/12/base44-logo-512x512-04.png',
        ],
        'image'    => [
            'https://base44creative.com/wp-content/uploads/2026/12/base44-image-1200x630-1.png',
			'https://base44creative.com/wp-content/uploads/2026/12/base44-image-800x800-1.png'
        ],
        'areaServed' => [
            [
                '@type' => 'City',
                'name'  => 'Durham',
                'containedInPlace' => [
                    '@type' => 'State',
                    'name'  => 'North Carolina',
                ],
            ],
            [
                '@type' => 'City',
                'name'  => 'Raleigh',
                'containedInPlace' => [
                    '@type' => 'State',
                    'name'  => 'North Carolina',
                ],
            ],
            [
                '@type' => 'City',
                'name'  => 'Chapel Hill',
                'containedInPlace' => [
                    '@type' => 'State',
                    'name'  => 'North Carolina',
                ],
            ],
        ],
        'serviceType' => [
            'WordPress Hosting',
            'WordPress Website Maintenance',
            'WordPress Website Design',
            'Website Development',
            'Graphic Design',
            'Email Marketing',
            'AI and Business Tools',
        ],
        'knowsAbout' => [
            'WordPress',
            'WooCommerce',
            'Website Development',
            'Website Hosting',
            'Website Maintenance',
            'Search Engine Optimization',
            'Graphic Design',
        ],
    ];

    echo '<script type="application/ld+json">' .
        wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) .
        '</script>' . "\n";
}
add_action( 'wp_head', 'base44_local_business_schema' );