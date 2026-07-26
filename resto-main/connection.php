<?php
require_once __DIR__ . '/config.php';

class Database{

    public static $connection;

    public static function setUpConnection(){
        if(!isset(Database::$connection)){
            Database::$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        }
    }

    // Legacy method (Vulnerable to SQL Injection - do not use for new code)
    public static function iud($q){
        Database::setUpConnection();
        Database::$connection->query($q);
    }

    // Legacy method (Vulnerable to SQL Injection - do not use for new code)
    public static function search($q){
        Database::setUpConnection();
        $resultset = Database::$connection->query($q);
        return $resultset;
    }

    // New Secure Method for Insert/Update/Delete
    public static function iud_prep($query, $types, ...$params){
        Database::setUpConnection();
        $stmt = Database::$connection->prepare($query);
        if ($stmt === false) {
            die("Prepare failed: " . Database::$connection->error);
        }
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();
    }

    // New Secure Method for Select
    public static function search_prep($query, $types, ...$params){
        Database::setUpConnection();
        $stmt = Database::$connection->prepare($query);
        if ($stmt === false) {
            die("Prepare failed: " . Database::$connection->error);
        }
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        // Return a mysqli_result object to remain compatible with existing fetch_assoc() logic
        return $result;
    }

}
?>