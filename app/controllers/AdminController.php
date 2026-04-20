<?php

class AdminController {
    private function validateCSRF() {
        require_once __DIR__ . '/../core/CSRF.php';
        
        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!CSRF::validateToken($csrfToken)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'CSRF令牌验证失败']);
            exit;
        }
    }
    public function index() {
        if (!Auth::isAdmin()) {
            header('Location: /login');
            exit;
        }
        
        $db = Database::getInstance()->getConnection();
        
        // 获取所有商家及其标签
        $stmt = $db->query("SELECT b.*, GROUP_CONCAT(t.name) as tag_names, GROUP_CONCAT(t.color) as tag_colors 
                           FROM businesses b 
                           LEFT JOIN business_tags bt ON b.id = bt.business_id
                           LEFT JOIN tags t ON bt.tag_id = t.id 
                           GROUP BY b.id
                           ORDER BY b.created_at DESC");
        $businesses = $stmt->fetchAll();
        
        // 获取所有标签
        $stmt = $db->query("SELECT * FROM tags");
        $tags = $stmt->fetchAll();
        
        require_once __DIR__ . '/../views/admin.php';
    }
    
    public function addBusiness() {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '无权限']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $name = $_POST['name'] ?? '';
            $address = $_POST['address'] ?? '';
            $tag_ids = $_POST['tag_ids'] ?? [];
            $longitude = $_POST['longitude'] ?? null;
            $latitude = $_POST['latitude'] ?? null;
            
            // 验证必填字段
            if (empty($name) || empty($address) || empty($tag_ids)) {
                echo json_encode(['success' => false, 'message' => '请填写必填字段']);
                return;
            }
            
            // 验证经纬度
            if (!$longitude || !$latitude) {
                echo json_encode(['success' => false, 'message' => '请在地图上选择位置']);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            try {
                $db->beginTransaction();
                
                // 插入商家
                $stmt = $db->prepare("INSERT INTO businesses (name, address, latitude, longitude) 
                                     VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $name, 
                    $address, 
                    $latitude, 
                    $longitude
                ]);
                
                $business_id = $db->lastInsertId();
                
                // 插入标签关联
                if (!empty($tag_ids)) {
                    $tagStmt = $db->prepare("INSERT IGNORE INTO business_tags (business_id, tag_id) VALUES (?, ?)");
                    foreach ($tag_ids as $tag_id) {
                        $tagStmt->execute([$business_id, $tag_id]);
                    }
                }
                
                $db->commit();
                echo json_encode(['success' => true, 'message' => '商家添加成功']);
            } catch (PDOException $e) {
                $db->rollBack();
                echo json_encode(['success' => false, 'message' => '添加失败: ' . $e->getMessage()]);
            }
        }
    }
    
    public function deleteBusiness() {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '无权限']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $id = $_POST['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => '参数错误']);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("DELETE FROM businesses WHERE id = ?");
            
            try {
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => '商家删除成功']);
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => '删除失败']);
            }
        }
    }
    
    public function searchPlace() {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '无权限']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $keyword = $_GET['q'] ?? '';
            
            if (empty($keyword)) {
                echo json_encode(['success' => false, 'message' => '请输入搜索关键词']);
                return;
            }
            
            // 调用高德地图Web服务API
            $amapService = new AmapService();
            $result = $amapService->searchPlace($keyword, '西安');
            
            if ($result) {
                echo json_encode(['success' => true, 'data' => $result]);
            } else {
                echo json_encode(['success' => false, 'message' => '搜索失败']);
            }
        }
    }
    
    public function addTag() {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '无权限']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $name = $_POST['name'] ?? '';
            $color = $_POST['color'] ?? '#3498db';
            
            if (empty($name)) {
                echo json_encode(['success' => false, 'message' => '标签名称不能为空']);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("INSERT INTO tags (name, color) VALUES (?, ?)");
            
            try {
                $stmt->execute([$name, $color]);
                echo json_encode(['success' => true, 'message' => '标签添加成功']);
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { // 重复键错误
                    echo json_encode(['success' => false, 'message' => '标签名称已存在']);
                } else {
                    echo json_encode(['success' => false, 'message' => '添加失败']);
                }
            }
        }
    }
    
    public function deleteTag() {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '无权限']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $id = $_POST['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => '参数错误']);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            try {
                // 先删除关联表中的记录
                $deleteRelationStmt = $db->prepare("DELETE FROM business_tags WHERE tag_id = ?");
                $deleteRelationStmt->execute([$id]);
                
                // 删除标签
                $deleteStmt = $db->prepare("DELETE FROM tags WHERE id = ?");
                $deleteStmt->execute([$id]);
                
                echo json_encode(['success' => true, 'message' => '标签删除成功']);
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => '删除失败']);
            }
        }
    }
    
    public function getBusiness() {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '无权限']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => '参数错误']);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            // 获取商家信息
            $stmt = $db->prepare("SELECT * FROM businesses WHERE id = ?");
            $stmt->execute([$id]);
            $business = $stmt->fetch();
            
            if (!$business) {
                echo json_encode(['success' => false, 'message' => '商家不存在']);
                return;
            }
            
            // 获取商家的标签
            $tagStmt = $db->prepare("SELECT tag_id FROM business_tags WHERE business_id = ?");
            $tagStmt->execute([$id]);
            $tagIds = $tagStmt->fetchAll(PDO::FETCH_COLUMN);
            
            $business['tag_ids'] = $tagIds;
            
            echo json_encode(['success' => true, 'data' => $business]);
        }
    }
    
    public function updateBusiness() {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '无权限']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            $id = $_POST['id'] ?? null;
            $name = $_POST['name'] ?? '';
            $address = $_POST['address'] ?? '';
            $tag_ids = $_POST['tag_ids'] ?? [];
            
            if (!$id || empty($name) || empty($address)) {
                echo json_encode(['success' => false, 'message' => '参数错误']);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            try {
                $db->beginTransaction();
                
                // 更新商家基本信息
                $stmt = $db->prepare("UPDATE businesses SET name = ?, address = ? WHERE id = ?");
                $stmt->execute([$name, $address, $id]);
                
                // 删除原有的标签关联
                $deleteStmt = $db->prepare("DELETE FROM business_tags WHERE business_id = ?");
                $deleteStmt->execute([$id]);
                
                // 插入新的标签关联
                if (!empty($tag_ids)) {
                    $tagStmt = $db->prepare("INSERT IGNORE INTO business_tags (business_id, tag_id) VALUES (?, ?)");
                    foreach ($tag_ids as $tag_id) {
                        $tagStmt->execute([$id, $tag_id]);
                    }
                }
                
                $db->commit();
                echo json_encode(['success' => true, 'message' => '商家更新成功']);
            } catch (PDOException $e) {
                $db->rollBack();
                echo json_encode(['success' => false, 'message' => '更新失败: ' . $e->getMessage()]);
            }
        }
    }
}