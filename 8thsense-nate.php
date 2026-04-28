<?php
/*
* Plugin Name: 8th Sense Configuration
* Plugin URI: https://8thsense.de
* Description: a simple plugin for configuration loop item for events
* Version: 1.0.1
* Author: Moja Asghari
* Author URI: https://8thsense.de
* License: GPL v2 or later
* License URI: https://www.gnu.org/licenses/gpl-2.0.html
* Text Domain: 8thsense-nate
* Domain Path: /languages
*/

defined('ABSPATH') or die;

define('EIGHTHSENSE_PLUGIN_NAME', '8thsense-nate');
define('EIGHTHSENSE_PLUGIN_VERSION', '1.0.1');
define('EIGHTHSENSE_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('EIGHTHSENSE_PLUGIN_URL', plugin_dir_url(__FILE__));

class Eight_Sense_Plugin
{
    public function __construct()
    {
        $this->includeDependencies();
        add_action('plugins_loaded', array($this, 'loadTextDomain'));
    }

    private function includeDependencies()
    {
        include_once EIGHTHSENSE_PLUGIN_PATH . 'shortcodes/event-loop.php';
    }

    public function loadTextDomain()
    {
        load_plugin_textdomain(EIGHTHSENSE_PLUGIN_NAME, false, basename(dirname(__FILE__)) . '/languages');
    }
}

$plugin = new Eight_Sense_Plugin();
