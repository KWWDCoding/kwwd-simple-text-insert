<?php
/**
 * Plugin Name: Simple Text Insert by KWWD
 * Plugin URI:  https://kwwdcoding.github.io/kwwd-simple-text-insert/index.html
 * Description: Insert predefined text snippets and shortcodes into the WordPress editor.
 * Version:     1.2.4
 * Author:      KWWD
 * License:     GPL3
 * Licence URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Update URI: https://raw.githubusercontent.com/KWWDCoding/kwwd-simple-text-insert/main/assets/';
 * Text Domain: kww-simple-text-insert
 */

defined( 'ABSPATH' ) || exit;
define( 'KWWD_STI_VERSION', '1.2.4' );

/**************************************************************
 * UPDATE CHECKER (GITHUB Method)
 *************************************************************/

require_once plugin_dir_path(__FILE__) . 'includes/plugin-update-checker/plugin-update-checker.php';
use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

$myUpdateChecker = PucFactory::buildUpdateChecker(
	'https://github.com/KWWDCoding/kwwd-simple-text-insert/',
	__FILE__,
	'kwwd-simple-series-for-wp'
);

//Set the branch that contains the stable release.
$myUpdateChecker->setBranch('main');

$myUpdateChecker->getVcsApi()->enableReleaseAssets();

/** PLUGIN ICONS ***/
$myUpdateChecker->addResultFilter(function($info) {
    if ($info) {
        $githubAssets = 'https://raw.githubusercontent.com/KWWDCoding/kwwd-simple-text-insert/main/assets/img/';

        $info->icons = array(
            '1x'      => $githubAssets . 'icon-128x128.png',
            '2x'      => $githubAssets . 'icon-256x256.png',
            'default' => $githubAssets . 'icon-128x128.png',
        );
    }
    return $info;
});

//Optional: If you're using a private repository, specify the access token like this:
//$myUpdateChecker->setAuthentication('your-token-here');
/***************** END PLUGIN UPDATE **************************/

define( 'KWWD_STI_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'KWWD_STI_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once KWWD_STI_PLUGIN_DIR . 'includes/class-admin.php';
require_once KWWD_STI_PLUGIN_DIR . 'includes/class-tinymce.php';
require_once KWWD_STI_PLUGIN_DIR . 'includes/class-gutenberg.php';

new KWWD_STI_Admin();
new KWWD_STI_TinyMCE();
new KWWD_STI_Gutenberg();
