<?php
/**
 * Plugin Name: Thumbnail Gallery Elementor
 * Plugin URI: https://1705.studio/
 * Description: A production-ready Elementor add-on that creates a beautiful Thumbnail Gallery widget with main image slider and thumbnail navigation.
 * Version: 1.0.2
 * Author: 1705 Studio
 * Author URI: https://1705.studio/
 * Text Domain: thumbnail-gallery-elementor
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.3
 * Requires PHP: 7.4
 * Elementor tested up to: 3.15
 * Elementor Pro tested up to: 3.15
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('TGE_VERSION', '1.0.1');
define('TGE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TGE_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('TGE_PLUGIN_FILE', __FILE__);

/**
 * Main Thumbnail Gallery Elementor Class
 */
final class TGE_Thumbnail_Gallery_Elementor {

    /**
     * Plugin instance
     */
    private static $_instance = null;

    /**
     * Minimum Elementor Version
     */
    const MINIMUM_ELEMENTOR_VERSION = '3.8.0';

    /**
     * Minimum PHP Version
     */
    const MINIMUM_PHP_VERSION = '7.4';

    /**
     * Instance
     */
    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'i18n'));
        add_action('plugins_loaded', array($this, 'init'));
    }

    /**
     * Load Textdomain
     */
    public function i18n() {
        load_plugin_textdomain('thumbnail-gallery-elementor', false, dirname(plugin_basename(__FILE__)) . '/languages/');
    }

    /**
     * Initialize the plugin
     */
    public function init() {
        // Check if Elementor installed and activated
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', array($this, 'admin_notice_missing_main_plugin'));
            return;
        }

        // Check for required Elementor version
        if (!version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
            add_action('admin_notices', array($this, 'admin_notice_minimum_elementor_version'));
            return;
        }

        // Check for required PHP version
        if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
            add_action('admin_notices', array($this, 'admin_notice_minimum_php_version'));
            return;
        }

        // Register widgets
        add_action('elementor/widgets/register', array($this, 'register_widgets'));

        // Register scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'register_scripts_styles'));
        add_action('elementor/frontend/after_enqueue_styles', array($this, 'enqueue_frontend_styles'));
    }

    /**
     * Admin notice for missing Elementor
     */
    public function admin_notice_missing_main_plugin() {
        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'thumbnail-gallery-elementor'),
            '<strong>' . esc_html__('Thumbnail Gallery Elementor', 'thumbnail-gallery-elementor') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'thumbnail-gallery-elementor') . '</strong>'
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    /**
     * Admin notice for minimum Elementor version
     */
    public function admin_notice_minimum_elementor_version() {
        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'thumbnail-gallery-elementor'),
            '<strong>' . esc_html__('Thumbnail Gallery Elementor', 'thumbnail-gallery-elementor') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'thumbnail-gallery-elementor') . '</strong>',
            self::MINIMUM_ELEMENTOR_VERSION
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    /**
     * Admin notice for minimum PHP version
     */
    public function admin_notice_minimum_php_version() {
        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'thumbnail-gallery-elementor'),
            '<strong>' . esc_html__('Thumbnail Gallery Elementor', 'thumbnail-gallery-elementor') . '</strong>',
            '<strong>' . esc_html__('PHP', 'thumbnail-gallery-elementor') . '</strong>',
            self::MINIMUM_PHP_VERSION
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    /**
     * Register widgets
     */
    public function register_widgets($widgets_manager) {
        require_once(TGE_PLUGIN_PATH . 'includes/class-thumbnail-gallery-widget.php');
        $widgets_manager->register(new \TGE_Thumbnail_Gallery_Widget());
    }

    /**
     * Register scripts and styles
     */
    public function register_scripts_styles() {
        // Register Swiper CSS and JS from CDN
        wp_register_style(
            'swiper-css',
            'https://cdn.jsdelivr.net/npm/swiper@11.0.5/swiper-bundle.min.css',
            array(),
            '11.0.5'
        );

        wp_register_script(
            'swiper-js',
            'https://cdn.jsdelivr.net/npm/swiper@11.0.5/swiper-bundle.min.js',
            array(),
            '11.0.5',
            true
        );

        // Register GLightbox for lightbox functionality
        wp_register_style(
            'glightbox-css',
            'https://cdn.jsdelivr.net/npm/glightbox@3.2.0/dist/css/glightbox.min.css',
            array(),
            '3.2.0'
        );

        wp_register_script(
            'glightbox-js',
            'https://cdn.jsdelivr.net/npm/glightbox@3.2.0/dist/js/glightbox.min.js',
            array(),
            '3.2.0',
            true
        );

        // Register plugin assets
        wp_register_style(
            'tge-style',
            TGE_PLUGIN_URL . 'assets/css/style.css',
            array('swiper-css', 'elementor-frontend'),
            TGE_VERSION
        );

        wp_register_script(
            'tge-init',
            TGE_PLUGIN_URL . 'assets/js/init.js',
            array('swiper-js'),
            TGE_VERSION,
            true
        );
    }

    /**
     * Enqueue frontend styles
     */
    public function enqueue_frontend_styles() {
        wp_enqueue_style('tge-style');
    }
}

// Initialize the plugin
TGE_Thumbnail_Gallery_Elementor::instance();
