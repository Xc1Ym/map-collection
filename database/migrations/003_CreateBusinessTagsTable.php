<?php

class CreateBusinessTagsTable {
    public function up($pdo) {
        $sql = "CREATE TABLE IF NOT EXISTS business_tags (
            id INT AUTO_INCREMENT PRIMARY KEY,
            business_id INT NOT NULL,
            tag_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
            FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE,
            UNIQUE KEY unique_business_tag (business_id, tag_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        
        $pdo->exec($sql);
    }
    
    public function down($pdo) {
        $pdo->exec("DROP TABLE IF EXISTS business_tags");
    }
}