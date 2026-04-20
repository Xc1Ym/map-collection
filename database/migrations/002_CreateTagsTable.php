<?php

class CreateTagsTable {
    public function up($pdo) {
        $sql = "CREATE TABLE IF NOT EXISTS tags (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL UNIQUE,
            color VARCHAR(7) DEFAULT '#3498db',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        
        $pdo->exec($sql);
        
        // 插入一些默认标签
        $defaultTags = [
            ['餐饮', '#ff6b6b'],
            ['购物', '#51cf66'],
            ['娱乐', '#339af0'],
            ['景点', '#ff922b'],
            ['住宿', '#845ef7']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO tags (name, color) VALUES (?, ?)");
        foreach ($defaultTags as $tag) {
            $stmt->execute($tag);
        }
    }
    
    public function down($pdo) {
        $pdo->exec("DROP TABLE IF EXISTS tags");
    }
}