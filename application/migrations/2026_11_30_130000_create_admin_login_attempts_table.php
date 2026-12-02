<?php

defined('DS') or exit('No direct access.');

class Create_Admin_Login_Attempts_Table
{
    public function up()
    {
        \System\Database::connection()->query("CREATE TABLE IF NOT EXISTS `admin_login_attempts` (`ip_hash` char(64) NOT NULL, `attempts` int unsigned NOT NULL DEFAULT '0', `window_started_at` datetime NOT NULL, PRIMARY KEY (`ip_hash`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function down()
    {
        \System\Database::connection()->query('DROP TABLE IF EXISTS `admin_login_attempts`');
    }
}
