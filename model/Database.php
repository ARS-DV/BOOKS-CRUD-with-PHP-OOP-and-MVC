<?php

class Database
{
    private static $dbName = 'if0_40061622_books';
    private static $dbHost = 'lsql100.infinityfree.com';
    private static $dbUsername = 'if0_40061622';
    private static $dbUserPassword = 'oEfN9eGjmfJis';

    private static $conn = null;

    public function __construct()
    {
        // die('Init function is not allowed');
    }

    public static function connect()
    {
        // One connection through whole application
        if (null == self::$conn) {
            try {
                self::$conn = new PDO("mysql:host=" . self::$dbHost . ";" . "dbname=" . self::$dbName, self::$dbUsername, self::$dbUserPassword);
            } catch (PDOException $e) {
                die($e->getMessage());
            }
        }
        return self::$conn;
    }

    public static function disconnect()
    {
        self::$conn = null;
    }
}

?>
