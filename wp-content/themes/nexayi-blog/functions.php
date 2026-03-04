<?php
/**
 * Nexayi Blog Theme Functions
 *
 * @package Nexayi_Blog
 */

if (!defined('ABSPATH')) {
    exit;
}

// Theme Constants
define('NEXAYI_VERSION', '1.0.0');
define('NEXAYI_THEME_DIR', get_template_directory());
define('NEXAYI_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function nexayi_setup() {
    // Add default posts and comments RSS feed links
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(800, 450, true);
    add_image_size('nexayi-card', 400, 225, true);
    add_image_size('nexayi-hero', 1200, 630, true);

    // Register Navigation Menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'nexayi-blog'),
        'footer-solutions' => __('Footer Solutions', 'nexayi-blog'),
        'footer-services' => __('Footer Services', 'nexayi-blog'),
        'footer-resources' => __('Footer Resources', 'nexayi-blog'),
        'footer-legal' => __('Footer Legal', 'nexayi-blog'),
    ));

    // HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Custom logo support
    add_theme_support('custom-logo', array(
        'height' => 38,
        'width' => 40,
        'flex-width' => true,
        'flex-height' => true,
    ));

    // Gutenberg support
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
}
add_action('after_setup_theme', 'nexayi_setup');

/**
 * Enqueue Scripts and Styles
 */
function nexayi_scripts() {
    // Tailwind CSS via CDN
    wp_enqueue_style('tailwindcss', 'https://cdn.tailwindcss.com', array(), NEXAYI_VERSION);

    // Google Fonts - Noto Sans TC
    wp_enqueue_style(
        'nexayi-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700&family=Noto+Sans+TC:wght@400;500;600;700&display=swap',
        array(),
        NEXAYI_VERSION
    );

    // Theme main stylesheet
    wp_enqueue_style('nexayi-style', get_stylesheet_uri(), array('nexayi-fonts'), NEXAYI_VERSION);

    // Custom CSS
    wp_enqueue_style('nexayi-custom', NEXAYI_THEME_URI . '/assets/css/custom.css', array('nexayi-style'), NEXAYI_VERSION);

    // Theme JavaScript
    wp_enqueue_script('nexayi-main', NEXAYI_THEME_URI . '/assets/js/main.js', array(), NEXAYI_VERSION, true);
}
add_action('wp_enqueue_scripts', 'nexayi_scripts');

/**
 * Add Tailwind CSS config to head
 */
function nexayi_tailwind_config() {
    ?>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        background: '#ffffff',
                        foreground: '#171717',
                    },
                    fontFamily: {
                        sans: ['Noto Sans', 'Noto Sans TC', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        }
    </style>
    <?php
}
add_action('wp_head', 'nexayi_tailwind_config', 1);

/**
 * Custom Walker for Tailwind-compatible navigation
 */
class Nexayi_Nav_Walker extends Walker_Nav_Menu {
    public function start_lvl(&$output, $depth = 0, $args = null) {
        $output .= '<div class="absolute top-full left-0 pt-2 hidden group-hover:block z-50">';
        $output .= '<div class="bg-white rounded-lg shadow-lg border border-gray-100 py-2 min-w-[200px]">';
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</div></div>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);

        if ($depth === 0) {
            $wrapper_class = $has_children ? 'relative group' : 'relative';
            $output .= '<div class="' . $wrapper_class . '">';
            $link_class = 'text-gray-700 hover:text-blue-600 font-medium transition-colors';
        } else {
            $link_class = 'block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors';
        }

        $output .= '<a href="' . esc_url($item->url) . '" class="' . $link_class . '">';
        $output .= esc_html($item->title);
        $output .= '</a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</div>';
        }
    }
}

/**
 * Excerpt length
 */
function nexayi_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'nexayi_excerpt_length');

/**
 * Excerpt more text
 */
function nexayi_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'nexayi_excerpt_more');

/**
 * Get reading time estimate
 */
function nexayi_reading_time($post_id = null) {
    $post = get_post($post_id);
    $content = strip_tags($post->post_content);
    $word_count = mb_strlen($content, 'UTF-8');
    $reading_time = ceil($word_count / 400); // Average reading speed for Chinese
    return max(1, $reading_time);
}

/**
 * Pagination
 */
function nexayi_pagination() {
    global $wp_query;

    $big = 999999999;
    $pages = paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $wp_query->max_num_pages,
        'type' => 'array',
        'prev_text' => __('Previous', 'nexayi-blog'),
        'next_text' => __('Next', 'nexayi-blog'),
    ));

    if (is_array($pages)) {
        echo '<nav class="flex justify-center gap-2 mt-12">';
        foreach ($pages as $page) {
            $page = str_replace('page-numbers', 'inline-flex items-center justify-center px-4 py-2 border border-gray-200 rounded-lg text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors', $page);
            $page = str_replace('current', 'bg-blue-600 text-white border-blue-600 hover:bg-blue-700 hover:text-white', $page);
            echo $page;
        }
        echo '</nav>';
    }
}

/**
 * Widget Areas
 */
function nexayi_widgets_init() {
    register_sidebar(array(
        'name' => __('Sidebar', 'nexayi-blog'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here.', 'nexayi-blog'),
        'before_widget' => '<div class="widget %2$s mb-6 p-6 bg-white rounded-lg shadow-sm">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="text-lg font-semibold text-gray-900 mb-4">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'nexayi_widgets_init');

/**
 * Get main site URL (for navigation links)
 */
function nexayi_main_site_url($path = '') {
    $main_url = 'https://www.71next.com';
    return $main_url . $path;
}

/**
 * Get categories with post count
 */
function nexayi_get_categories() {
    return get_categories(array(
        'orderby' => 'count',
        'order' => 'DESC',
        'hide_empty' => true,
    ));
}

/**
 * Related posts
 */
function nexayi_related_posts($post_id = null, $count = 3) {
    $post = get_post($post_id);
    $categories = wp_get_post_categories($post->ID);

    if (empty($categories)) {
        return new WP_Query();
    }

    return new WP_Query(array(
        'category__in' => $categories,
        'post__not_in' => array($post->ID),
        'posts_per_page' => $count,
        'orderby' => 'rand',
    ));
}
