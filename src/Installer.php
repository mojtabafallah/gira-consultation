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
    }
}