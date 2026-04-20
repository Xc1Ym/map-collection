<?php

class AmapService {
    private $apiKey;
    private $securityKey;
    
    public function __construct() {
        $this->apiKey = getenv('AMAP_API_KEY');
        $this->securityKey = getenv('AMAP_SECURITY_KEY');
    }
    
    public function geocode($address) {
        $url = "https://restapi.amap.com/v3/geocode/geo?address=" . urlencode($address) . "&key=" . $this->apiKey;
        
        $response = file_get_contents($url);
        $data = json_decode($response, true);
        
        if ($data['status'] == '1' && !empty($data['geocodes'])) {
            $location = $data['geocodes'][0]['location'];
            list($longitude, $latitude) = explode(',', $location);
            
            return [
                'latitude' => floatval($latitude),
                'longitude' => floatval($longitude),
                'formatted_address' => $data['geocodes'][0]['formatted_address']
            ];
        }
        
        return null;
    }
    
    public function getStaticMapUrl($latitude, $longitude, $zoom = 15, $size = '600*400') {
        $markers = "mid,0xFF0000,A:{$longitude},{$latitude}";
        return "https://restapi.amap.com/v3/staticmap?location={$longitude},{$latitude}&zoom={$zoom}&size={$size}&markers={$markers}&key={$this->apiKey}";
    }
    
    public function calculateDistance($fromLat, $fromLng, $toLat, $toLng) {
        $url = "https://restapi.amap.com/v3/distance?origins={$fromLng},{$fromLat}&destination={$toLng},{$toLat}&key={$this->apiKey}";
        
        $response = file_get_contents($url);
        $data = json_decode($response, true);
        
        if ($data['status'] == '1' && !empty($data['results'])) {
            return $data['results'][0]['distance'];
        }
        
        return null;
    }
    
    public function searchPlace($keyword, $city = '') {
        $url = "https://restapi.amap.com/v3/place/text?keywords=" . urlencode($keyword) . "&city=" . urlencode($city) . "&output=json&key=" . $this->apiKey;
        
        $response = file_get_contents($url);
        $data = json_decode($response, true);
        
        if ($data['status'] == '1' && !empty($data['pois'])) {
            $results = [];
            foreach ($data['pois'] as $poi) {
                $results[] = [
                    'name' => $poi['name'],
                    'address' => $poi['address'],
                    'longitude' => floatval(explode(',', $poi['location'])[0]),
                    'latitude' => floatval(explode(',', $poi['location'])[1])
                ];
            }
            return $results;
        }
        
        return null;
    }
}