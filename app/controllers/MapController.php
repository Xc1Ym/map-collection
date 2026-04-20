<?php

class MapController {
    public function index() {
        $amapService = new AmapService();
        $apiKey = getenv('AMAP_API_KEY');
        
        // 获取所有商家数据
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT b.*, GROUP_CONCAT(t.name) as tag_names, GROUP_CONCAT(t.color) as tag_colors 
                           FROM businesses b 
                           LEFT JOIN business_tags bt ON b.id = bt.business_id
                           LEFT JOIN tags t ON bt.tag_id = t.id
                           GROUP BY b.id ORDER BY b.id DESC");
        $businesses = $stmt->fetchAll();
        
        // 获取所有标签
        $stmt = $db->query("SELECT * FROM tags");
        $tags = $stmt->fetchAll();
        
        require_once __DIR__ . '/../views/map.php';
    }
}