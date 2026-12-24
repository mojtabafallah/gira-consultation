<?php
/**
 * Plugin Name: درخواست مشاوره گیرا
 * Description: صفحه مستقل مشاوره و مدیریت درخواست‌ها در پیشخوان
 * Version: 1.1.0
 * Author: mojtaba fallah
 * Author URI: https://github.com/mojtabafallah/
 * Requires PHP: 7.4
 */
namespace GiraConsult;
defined('ABSPATH') || exit;

const PLUGIN_FILE = __FILE__;
const VERSION = '1.1.0';
const PAGE_OPTION = 'gira_page_id';

require_once __DIR__ . '/src/Installer.php';
require_once __DIR__ . '/src/RequestStore.php';
require_once __DIR__ . '/src/WordPressStore.php';
require_once __DIR__ . '/src/RequestValidator.php';
require_once __DIR__ . '/src/FormController.php';
require_once __DIR__ . '/src/AdminController.php';

register_activation_hook(__FILE__, [Installer::class, 'activate']);

// وابستگی‌ها فقط در نقطه راه‌اندازی افزونه ساخته می‌شوند.
add_action('plugins_loaded', static function (): void {
    global $wpdb;

    $services = require __DIR__ . '/services.php';
    $store = new WordPressStore($wpdb);
    $validator = new RequestValidator(array_keys($services));

    (new FormController($store, $validator, $services))->register();
    (new AdminController($store, $services))->register();
});