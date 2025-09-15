<?php
/**
Plugin Name: سیستم تیکت آنلاین
Version: 3.1.5
Description: سیستم تیکت حرفه ای و پشتیبانی
 **/
if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access allowed
}
// Define PATH and URL constant
define( 'NIRWEB_SUPPORT_TICKET_VER', '2.8.8 ');
define( 'NIRWEB_SUPPORT_SLUG', plugin_basename(__FILE__) );
define( 'NIRWEB_SUPPORT_TICKET_FILE', __FILE__ );
define( 'NIRWEB_SUPPORT_TICKET', trailingslashit( get_template_directory() . '/include/classes/pweb-support' ) );
define( 'NIRWEB_SUPPORT_INC_TICKET', trailingslashit( NIRWEB_SUPPORT_TICKET . 'inc' ) );
define( 'NIRWEB_SUPPORT_INC_ADMIN_TICKET', trailingslashit( NIRWEB_SUPPORT_INC_TICKET . 'admin' ) );
define( 'NIRWEB_SUPPORT_INC_ADMIN_THEMES_TICKET', trailingslashit( NIRWEB_SUPPORT_INC_ADMIN_TICKET . 'themes' ) );
define( 'NIRWEB_SUPPORT_INC_ADMIN_FUNCTIONS_TICKET', trailingslashit( NIRWEB_SUPPORT_INC_ADMIN_TICKET . 'functions' ) );
define( 'NIRWEB_SUPPORT_URL_TICKET', trailingslashit( get_template_directory_uri() . '/include/classes/pweb-support' ) );
define( 'NIRWEB_SUPPORT_URL_CSS_TICKET', trailingslashit( NIRWEB_SUPPORT_URL_TICKET . 'assets/css' ) );
define( 'NIRWEB_SUPPORT_URL_JS_TICKET', trailingslashit( NIRWEB_SUPPORT_URL_TICKET . 'assets/js' ) );
define( 'NIRWEB_SUPPORT_URL_CODESTAR_TICKET', trailingslashit( NIRWEB_SUPPORT_URL_TICKET . 'assets/codestar' ) );
define( 'NIRWEB_SUPPORT_INC_USER_THEMES_TICKET', trailingslashit( NIRWEB_SUPPORT_INC_TICKET . 'user/themes' ) );
define( 'NIRWEB_SUPPORT_INC_USER_FUNCTIONS_TICKET', trailingslashit( NIRWEB_SUPPORT_INC_TICKET . 'user/functions' ) );
define( 'pweb_ticket', get_option( 'nirweb_ticket_perfix' ) );

if ( ! function_exists( 'is_plugin_active' ) ) {
	   require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'jquery' );
	}
);

function loadlanguagestheme()
{
	load_theme_textdomain( 'pweb-support', NIRWEB_SUPPORT_TICKET . 'languages/pweb-support-fa_IR.mo' );
}
add_action('after_setup_theme', 'loadlanguagestheme');

if (!function_exists('pweb_get_option')) {
    function pweb_get_option($option_name, $default = false) {
        // Check if Codestar Framework is active and options are available
        if (class_exists('CSF') && is_array(get_option('options'))) {
            $theme_options = get_option('options');

            // Map old option names to new theme option names
            $option_map = [
                'icon_nirweb_ticket_front' => 'icon_neo_ticket_front',
                'text_top_send_mail_nirweb_ticket' => 'text_top_send_mail_neo_ticket',
                'position_icon_nirweb_ticket_front' => 'position_icon_neo_ticket_front'
            ];

            $theme_option_name = isset($option_map[$option_name]) ? $option_map[$option_name] : $option_name;

            // Check for the option in the theme settings
            if (isset($theme_options[$theme_option_name])) {
                // Handle special cases, e.g., media URLs
                if (is_array($theme_options[$theme_option_name]) && isset($theme_options[$theme_option_name]['url'])) {
                    return $theme_options[$theme_option_name]['url'];
                }
                return $theme_options[$theme_option_name];
            }
        }

        // Fallback to the original get_option if not found in theme options
        return get_option($option_name, $default);
    }
}

 require_once NIRWEB_SUPPORT_TICKET . 'core/core.php';
