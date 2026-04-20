<?php

class Database {
    private $pdo;
    private static $instance = null;
    
    private function __construct() {
        $this->connect();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function connect() {
        try {
            $host = getenv('DB_HOST') ?: 'localhost';
            $port = getenv('DB_PORT') ?: '3306';
            $dbname = getenv('DB_DATABASE') ?: 'map_collection';
            $username = getenv('DB_USERNAME') ?: 'root';
            $password = getenv('DB_PASSWORD') ?: '';
            
            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            die("数据库连接失败: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function runMigrations() {
        $migrationFiles = glob(__DIR__ . '/../../database/migrations/*.php');
        sort($migrationFiles);
        
        foreach ($migrationFiles as $file) {
            require_once $file;
            // 从文件名提取类名（去掉数字前缀）
            $baseName = basename($file, '.php');
            $className = str_replace(' ', '', ucwords(str_replace('_', ' ', preg_replace('/^\d+_/', '', $baseName))));
            
            if (class_exists($className)) {
                $migration = new $className();
                $migration->up($this->pdo);
                echo "已执行迁移: {$className}\n";
            } else {
                echo "错误: 类 {$className} 不存在\n";
            }
        }
    }
}