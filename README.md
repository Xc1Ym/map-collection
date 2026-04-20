# 地图收藏系统

一个基于PHP的地图商家收藏管理系统，支持高德地图API集成，提供商家管理和地图标注功能。

## 功能特性

- 🗺️ 高德地图集成，支持地点搜索和标注
- 🏪 商家信息管理（添加、编辑、删除）
- 🏷️ 分类标签管理
- 🔐 管理员身份验证
- 🛡️ 完善的安全防护（CSRF、XSS、SQL注入防护）
- 📱 响应式设计，支持移动端

## 技术栈

- **后端**: PHP 7.4+
- **数据库**: MySQL/MariaDB
- **前端**: HTML5, CSS3, JavaScript
- **地图服务**: 高德地图API
- **架构**: MVC模式

## 快速开始

详细部署指南请查看 [DEPLOYMENT.md](./DEPLOYMENT.md)

### 基本步骤：

1. 配置环境变量（复制 `.env.example` 到 `.env`）
2. 配置数据库连接
3. 设置高德地图API密钥
4. 运行数据库迁移：`php database/migrate.php`
5. 配置Web服务器指向 `public/` 目录
6. 访问应用

## 项目结构

```
map_collection/
├── app/                 # 应用核心代码
│   ├── controllers/     # 控制器
│   ├── core/           # 核心组件
│   ├── models/         # 数据模型
│   └── views/          # 视图模板
├── config/             # 配置文件
├── database/           # 数据库相关
│   └── migrations/     # 数据库迁移文件
├── public/             # Web根目录
│   ├── css/           # 样式文件
│   ├── js/            # JavaScript文件
│   └── index.php      # 入口文件
└── DEPLOYMENT.md      # 部署指南
```

## 安全特性

- ✅ CSRF防护 - 所有表单提交都验证令牌
- ✅ XSS防护 - 用户输入都经过HTML转义
- ✅ SQL注入防护 - 使用PDO预处理语句
- ✅ 会话管理 - 安全的会话处理
- ✅ 输入验证 - 服务器端验证所有输入

## 默认账号

- **管理员**: admin / admin123

## 许可证

MIT License

## 支持

如有问题请查看部署指南或检查错误日志。