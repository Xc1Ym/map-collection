<?php

class ApiController {
    public function getMapConfig() {
        header('Content-Type: application/json');

        $jsApiKey = getenv('AMAP_JS_API_KEY');

        echo json_encode([
            'success' => true,
            'data' => [
                'apiKey' => $jsApiKey,
                'mapVersion' => '2.0'
            ]
        ]);
    }
    
    public function getBusinesses() {
        header('Content-Type: application/json');
        
        $db = Database::getInstance()->getConnection();
        
        $tagFilter = $_GET['tag'] ?? null;
        
        $sql = "SELECT b.*, GROUP_CONCAT(t.name) as tag_names, GROUP_CONCAT(t.color) as tag_colors 
                FROM businesses b 
                LEFT JOIN business_tags bt ON b.id = bt.business_id
                LEFT JOIN tags t ON bt.tag_id = t.id 
                WHERE 1=1";
        
        $params = [];
        
        if ($tagFilter) {
            $sql .= " AND t.name = ?";
            $params[] = $tagFilter;
        }
        
        $sql .= " GROUP BY b.id ORDER BY b.id DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $businesses = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'data' => $businesses
        ]);
    }

    public function getStaticMap() {
        $center = $_GET['center'] ?? '108.946465,34.261433';
        $zoom = $_GET['zoom'] ?? 13;
        $size = $_GET['size'] ?? '600*400';
        $markers = $_GET['markers'] ?? '';

        $apiKey = getenv('AMAP_API_KEY');

        // 构建高德地图静态地图URL
        $url = "https://restapi.amap.com/v3/staticmap?location={$center}&zoom={$zoom}&size={$size}&key={$apiKey}";

        if (!empty($markers)) {
            $url .= "&markers={$markers}";
        }

        // 重定向到高德地图静态地图服务
        header('Location: ' . $url);
        exit;
    }

    public function geocode() {
        header('Content-Type: application/json');

        $lng = $_GET['lng'] ?? null;
        $lat = $_GET['lat'] ?? null;

        if (!$lng || !$lat) {
            echo json_encode([
                'success' => false,
                'message' => '经纬度参数缺失'
            ]);
            return;
        }

        $apiKey = getenv('AMAP_API_KEY');
        $url = "https://restapi.amap.com/v3/geocode/regeo?location={$lng},{$lat}&key={$apiKey}&radius=1000&extensions=base";

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] == '1' && !empty($data['regeocode'])) {
            echo json_encode([
                'success' => true,
                'data' => [
                    'formatted_address' => $data['regeocode']['formatted_address'],
                    'address_component' => $data['regeocode']['addressComponent']
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => '逆地理编码失败'
            ]);
        }
    }
}