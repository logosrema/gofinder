<?php

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $host = 'localhost';
        $dbname = 'mgfx';  
        $username = 'root';      
        $password = '';       
        // $host = 'https://winsstarts.com';
        // $dbname = 'crypto_mgr';  
        // $username = 'enzerhub';      
        // $password = 'enzerhub';       
        try {
            $this->pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    // Singleton: one instance reused everywhere
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }

    // SELECT all rows
   public static function select($query, $params = []) {
    $pdo = self::getInstance();
    $stmt = $pdo->prepare($query);

    // Bind values with correct types
    foreach ($params as $index => $value) {
        $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
        $stmt->bindValue($index + 1, $value, $paramType);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    // SELECT one row
    public static function selectOne($query, $params = []) {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // INSERT a record
    public static function insert($query, $params = []) {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $pdo->lastInsertId(); // Return inserted ID
    }

    // UPDATE a record
    public static function update($query, $params = []) {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare($query);
        return $stmt->execute($params); // Returns true/false
    }

    // DELETE a record
    public static function delete($query, $params = []) {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare($query);
        return $stmt->execute($params); // Returns true/false
    }
    
    // COUNT records
        public static function count($query, $params = []) {
            $pdo = self::getInstance();
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);

            return $stmt->fetchColumn(); // returns the count
        }
}