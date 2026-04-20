# 数据库初始化

## 快速开始

### 方法一：使用SQL文件（推荐）
```bash
# 登录MySQL
mysql -u root -p

# 执行SQL文件
source /path/to/map_collection/database/schema.sql
```

### 方法二：使用命令行
```bash
# 直接执行SQL文件
mysql -u root -p < database/schema.sql

# 或者指定数据库
mysql -u root -p map_collection < database/schema.sql
```

### 方法三：手动执行（分步）
```sql
-- 创建数据库
CREATE DATABASE map_collection CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE map_collection;

-- 然后复制 schema.sql 中的内容逐行执行
```

## 数据库结构

### 表说明

1. **users** - 用户表
   - 管理员账号: admin / admin123
   - 密码使用PHP password_hash() 加密

2. **tags** - 标签分类表
   - 包含5个默认分类标签
   - 每个标签有对应的颜色

3. **businesses** - 商家信息表
   - 存储商家基本信息
   - 包含经纬度坐标

4. **business_tags** - 商家标签关联表
   - 多对多关系表
   - 支持一个商家多个标签

### 默认数据

- **管理员账户**: admin / admin123
- **默认标签**: 餐饮、购物、娱乐、景点、住宿
- **示例商家**: 西安钟楼、大雁塔、回民街

## 维护操作

### 备份数据库
```bash
mysqldump -u root -p map_collection > backup_$(date +%Y%m%d).sql
```

### 恢复数据库
```bash
mysql -u root -p map_collection < backup_file.sql
```

### 重置数据库
```bash
# 删除并重新创建
mysql -u root -p -e "DROP DATABASE IF EXISTS map_collection; CREATE DATABASE map_collection;"
mysql -u root -p map_collection < database/schema.sql
```

## 注意事项

1. 确保MySQL版本 >= 5.7
2. 字符集使用 utf8mb4 支持中文和emoji
3. 默认管理员密码为 admin123
4. 如果需要修改密码，使用PHP password_hash() 函数生成新哈希

## 故障排除

如果遇到外键约束错误，请按以下顺序执行：
1. 先创建 tags 表
2. 再创建 businesses 表  
3. 最后创建 business_tags 表

或者直接使用提供的 schema.sql 文件，它已经处理好了执行顺序。