<?php
/**
 * Fresh Laundry POS - Database Singleton Wrapper (MySQLi)
 */

class Database
{
    private static ?mysqli $connection = null;

    /**
     * Mengambil instance koneksi MySQLi singleton
     */
    public static function getConnection(): mysqli
    {
        if (self::$connection === null) {
            $host     = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
            $user     = defined('DB_USER') ? DB_USER : 'root';
            $password = defined('DB_PASS') ? DB_PASS : '';
            $database = defined('DB_NAME') ? DB_NAME : 'laundry_fresh';
            $port     = defined('DB_PORT') ? (int) DB_PORT : 3306;

            mysqli_report(MYSQLI_REPORT_OFF);
            self::$connection = new mysqli($host, $user, $password, $database, $port);

            if (self::$connection->connect_error) {
                die('Koneksi database gagal: ' . self::$connection->connect_error);
            }

            self::$connection->set_charset(defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4');
        }

        return self::$connection;
    }

    /**
     * Eksekusi query langsung
     */
    public static function query(string $sql): mysqli_result|bool
    {
        return self::getConnection()->query($sql);
    }

    /**
     * Helper prepare statement
     */
    public static function prepare(string $sql): mysqli_stmt|false
    {
        return self::getConnection()->prepare($sql);
    }

    /**
     * Escape string untuk keamanan
     */
    public static function escape(string $value): string
    {
        return self::getConnection()->real_escape_string($value);
    }

    /**
     * Ambil last insert ID
     */
    public static function lastInsertId(): int|string
    {
        return self::getConnection()->insert_id;
    }
}
