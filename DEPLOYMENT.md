# 地图收藏系统 - 部署指南

## 环境要求

- PHP 7.4+ (推荐 PHP 8.0+)
- MySQL 5.7+ 或 MariaDB 10.3+
- Web服务器 (Apache/Nginx)
- Composer (可选，用于依赖管理)

## 快速开始

### 1. 克隆项目
```bash
git clone <repository-url>
cd map_collection
```

### 2. 配置环境变量
创建 `.env` 文件：
```bash
cp config/.env.example .env
```

编辑 `.env` 文件，配置以下参数：
```env
# 数据库配置
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=map_collection
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# 高德地图API配置
AMAP_API_KEY=your_amap_api_key_here

# 应用配置
APP_ENV=production
APP_DEBUG=false
```

### 3. 安装依赖
```bash
# 如果有composer.json文件
composer install

# 或者直接确保以下PHP扩展已安装：
# - pdo_mysql
# - mbstring
# - json
# - session
```

### 4. 数据库初始化
```bash
# 运行数据库迁移
php database/migrate.php
```

### 5. 配置Web服务器

#### Apache配置 (.htaccess)
确保 `public/.htaccess` 文件存在：
```apache
RewriteEngine On
RewriteBase /

# 重定向所有请求到index.php
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### Nginx配置
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/map_collection/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php$is_args$args;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

### 6. 设置文件权限
```bash
chmod -R 755 storage/
chmod -R 755 public/
chown -R www-data:www-data .  # 如果使用Apache/Nginx用户
```

### 7. 访问应用
打开浏览器访问：
- 前台地图: http://your-domain.com/
- 后台管理: http://your-domain.com/admin

默认管理员账号：
- 用户名: admin
- 密码: admin123

## 安全配置

### 生产环境安全设置
1. 确保 `.env` 文件中 `APP_DEBUG=false`
2. 禁用PHP错误显示：
   ```ini
   display_errors = Off
   log_errors = On
   ```
3. 配置适当的文件权限
4. 定期更新依赖包

### CSRF防护
系统已内置CSRF防护，所有表单提交都会验证令牌。

### SQL注入防护
使用PDO预处理语句，有效防止SQL注入。

### XSS防护
所有用户输入都经过 `htmlspecialchars` 处理。

## 备份与恢复

### 数据库备份
```bash
# 备份数据库
mysqldump -u username -p map_collection > backup_$(date +%Y%m%d).sql

# 恢复数据库
mysql -u username -p map_collection < backup_file.sql
```

### 文件备份
```bash
# 备份整个项目（排除缓存和日志）
tar -czf map_collection_backup_$(date +%Y%m%d).tar.gz --exclude="*.log" --exclude="tmp/*" .
```

## 故障排除

### 常见问题

1. **数据库连接错误**
   - 检查 `.env` 文件中的数据库配置
   - 确保MySQL服务正在运行

2. **高德地图无法使用**
   - 检查 `AMAP_API_KEY` 是否正确配置
   - 确认API密钥有足够的权限

3. **权限错误**
   - 确保Web服务器用户有读写权限
   - 检查文件权限设置

4. **路由404错误**
   - 检查Web服务器重写规则配置
   - 确保 `mod_rewrite` 已启用 (Apache)

### 日志查看
- PHP错误日志：查看Web服务器错误日志
- 应用日志：检查 `storage/logs/` 目录（如果启用）

## 更新维护

### 更新应用
```bash
# 拉取最新代码
git pull origin main

# 更新依赖
composer update

# 运行数据库迁移（如果有）
php database/migrate.php

# 清除缓存（如果有）
rm -rf storage/cache/*
```

### 监控
建议设置监控：
- 服务器资源使用情况
- 数据库连接数
- 应用响应时间
- 错误日志监控

## 技术支持

如有问题，请检查：
1. 错误日志文件
2. PHP版本和扩展要求
3. 数据库连接配置
4. 文件权限设置

确保所有步骤都正确执行后，应用应该可以正常运行。