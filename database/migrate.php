<?php

require_once __DIR__ . '/../app/core/Config.php';
require_once __DIR__ . '/../app/core/Database.php';

// 加载配置
Config::load();

// 初始化数据库
$database = Database::getInstance();

// 执行迁移
echo "开始执行数据库迁移...\n";
$database->runMigrations();
echo "数据库迁移完成!\n";

// 测试连接
try {
    $pdo = $database->getConnection();
    echo "数据库连接成功!\n";
    
    // 显示表结构
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "当前数据库表: " . implode(', ', $tables) . "\n";
    
} catch (PDOException $e) {
    echo "数据库错误: " . $e->getMessage() . "\n";
}