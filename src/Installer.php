<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

final class Installer
{
    public const TABLE = 'gira_requests';

    public static function activate(): void
    {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $table = $wpdb->prefix . self::TABLE;
        dbDelta("CREATE TABLE $table (
            id bigint unsigned NOT NULL AUTO_INCREMENT,
            fullname varchar(100) NOT NULL,
            mobile varchar(11) NOT NULL,
            service varchar(20) NOT NULL,
            details text NOT NULL,
            followed tinyint unsigned NOT NULL DEFAULT 0,
            created datetime NOT NULL,
            PRIMARY KEY  (id)
        ) " . $wpdb->get_charset_collate() . ";");

        // فعال‌سازی مجدد نباید برگه تکراری بسازد یا محتوای مدیر را بازنویسی کند.
        $pageId = (int) get_option(PAGE_OPTION);
        if ($pageId && get_post_type($pageId) === 'page') {
            return;
        }

        $pageId = wp_insert_post([
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => 'درخواست مشاوره گیرا',
            'post_name'   => 'gira-consultation',
        ], true);

        if (is_wp_error($pageId)) {
            wp_die(esc_html($pageId->get_error_message()));
        }

        update_option(PAGE_OPTION, $pageId);
    }
}