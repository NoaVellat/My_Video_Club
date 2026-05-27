<?php
class Database {
    private static $pdo = null;

    public static function getConnection() {
        if (self::$pdo === null) {
            $host = 'localhost';
            $dbname = 'my_video_club';
            $user = 'root';      // à adapter selon ta config
            $pass = '';          // sous XAMPP root sans mot de passe
            try {
                self::$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erreur BDD : " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}