<?php
/**
 * Plugin Name: HostBill Pricing Tables
 * Plugin URI: https://pcpatrol.nl
 * Description: Moderne, conversie-geoptimaliseerde pricing tables met HostBill API integratie. Elementor-ready en volledig responsive.
 * Version: 1.2.4
 * Author: PC Patrol
 * Author URI: https://pcpatrol.nl
 * Text Domain: hostbill-pricing-tables
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('HBPT_VERSION', '1.2.4');
define('HBPT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('HBPT_PLUGIN_URL', plugin_dir_url(__FILE__));

class HostBill_Pricing_Tables {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->includes();
        $this->init_hooks();
    }

    private function includes() {
        require_once HBPT_PLUGIN_DIR . 'includes/class-hbpt-api.php';
        require_once HBPT_PLUGIN_DIR . 'includes/class-hbpt-admin.php';
        require_once HBPT_PLUGIN_DIR . 'includes/class-hbpt-shortcode.php';
    }

    private function init_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }

    public function enqueue_scripts() {
        wp_enqueue_style(
            'hbpt-pricing-tables',
            HBPT_PLUGIN_URL . 'assets/css/pricing-tables.css',
            array(),
            HBPT_VERSION
        );

        wp_enqueue_script(
            'hbpt-pricing-tables',
            HBPT_PLUGIN_URL . 'assets/js/pricing-tables.js',
            array('jquery'),
            HBPT_VERSION,
            true
        );
    }

    public function enqueue_admin_scripts($hook) {
        if ('toplevel_page_hostbill-pricing-tables' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'hbpt-admin',
            HBPT_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            HBPT_VERSION
        );
    }
}

function HBPT() {
    return HostBill_Pricing_Tables::get_instance();
}

HBPT();
