<?php

/**
 * Plugin Name: Single Product Dimensional Price
 * Plugin URI: https://trustwebzone.com/
 * Description: Single Product Dimensional Price
 * Author: MD.Moniruzzaman
 * Author URI: https://trustwebzone.com/
 * Developer: Md. Moniruzzaman
 * Developer URI: https://trustwebzone.com/
 * Text Domain: spdp
 * Domain Path: /languages
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 */


if (!defined('ABSPATH')) {
    die('are you cheating');
}

define("SPDP_PLUGINS_PATH", plugin_dir_path(__FILE__));
define("SPDP_PLUGINS_DIR_URL", plugin_dir_url(__FILE__));


add_action('wp_enqueue_scripts', 'spdp_custom_enqueue_assets');


// Enqueue CSS and JavaScript
function spdp_custom_enqueue_assets()
{
    $currency_symbol = get_woocommerce_currency_symbol();

    wp_enqueue_style('bootstrap-min', plugin_dir_url(__FILE__) . 'assets/css/bootstrap.min.css');
    wp_enqueue_style('style-css', plugin_dir_url(__FILE__) . 'assets/css/style.css');



    wp_enqueue_script('bootstrap-min', plugin_dir_url(__FILE__) . 'assets/js/bootstrap.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('script-js', plugin_dir_url(__FILE__) . 'assets/js/script.js', array('jquery'), '1.0.0', true);
    wp_localize_script(
        'script-js',
        'single_product_dimension',
        array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'currency_symbol' => $currency_symbol,

        )
    );
}


include_once SPDP_PLUGINS_PATH . '/includes/admin.php';
include_once SPDP_PLUGINS_PATH . '/includes/frontend.php';

if (is_admin() && defined('DOING_AJAX') && DOING_AJAX) {
    include_once SPDP_PLUGINS_PATH . '/ajax.php';
}
