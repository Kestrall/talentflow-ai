<?php
/**
 * Plugin Name: TalentFlow AI
 * Plugin URI: https://github.com/Kestrall/talentflow-ai
 * Description: AI-powered recruitment platform for WordPress.
 * Version: 0.1.0
 * Author: Kestrall
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

use TalentFlow\Core\Plugin;

$plugin = new Plugin();
$plugin->boot();