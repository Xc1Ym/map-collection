-- 地图收藏系统数据库初始化脚本
-- 创建时间: 2025-08-22
-- 说明: 此文件包含创建地图收藏系统所需的所有数据库表结构和默认数据

-- 创建数据库
CREATE DATABASE IF NOT EXISTS map_collection CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE map_collection;

-- 1. 创建用户表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 插入默认管理员账户
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE password = VALUES(password), role = VALUES(role);

-- 2. 创建标签表
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    color VARCHAR(7) DEFAULT '#3498db',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 插入默认标签数据
INSERT INTO tags (name, color) VALUES 
('餐饮', '#ff6b6b'),
('购物', '#51cf66'),
('娱乐', '#339af0'),
('景点', '#ff922b'),
('住宿', '#845ef7')
ON DUPLICATE KEY UPDATE color = VALUES(color);

-- 3. 创建商家表
CREATE TABLE IF NOT EXISTS businesses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    description TEXT,
    phone VARCHAR(20),
    website VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. 创建商家标签关联表
CREATE TABLE IF NOT EXISTS business_tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    tag_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE,
    UNIQUE KEY unique_business_tag (business_id, tag_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 插入示例商家数据（可选）
INSERT INTO businesses (name, address, latitude, longitude, description) VALUES 
('西安钟楼', '西安市碑林区东大街与南大街交汇处', 34.261433, 108.946465, '西安标志性建筑，明代古建筑'),
('大雁塔', '西安市雁塔区大雁塔南广场', 34.219550, 108.964466, '唐代古塔，佛教文化圣地'),
('回民街', '西安市莲湖区北院门', 34.264355, 108.940299, '西安著名美食街，回族文化聚集地')
ON DUPLICATE KEY UPDATE address = VALUES(address), latitude = VALUES(latitude), longitude = VALUES(longitude), description = VALUES(description);

-- 插入示例商家标签关联（可选）
INSERT INTO business_tags (business_id, tag_id) VALUES 
(1, 4), -- 钟楼 -> 景点
(2, 4), -- 大雁塔 -> 景点  
(3, 1)  -- 回民街 -> 餐饮
ON DUPLICATE KEY UPDATE tag_id = VALUES(tag_id);

-- 创建索引优化查询性能
CREATE INDEX idx_businesses_location ON businesses(latitude, longitude);
CREATE INDEX idx_businesses_name ON businesses(name);
CREATE INDEX idx_tags_name ON tags(name);
CREATE INDEX idx_business_tags_business ON business_tags(business_id);
CREATE INDEX idx_business_tags_tag ON business_tags(tag_id);

-- 显示表结构信息
SHOW TABLES;

-- 显示各表记录数
SELECT 'users' as table_name, COUNT(*) as record_count FROM users
UNION ALL
SELECT 'tags', COUNT(*) FROM tags
UNION ALL  
SELECT 'businesses', COUNT(*) FROM businesses
UNION ALL
SELECT 'business_tags', COUNT(*) FROM business_tags;