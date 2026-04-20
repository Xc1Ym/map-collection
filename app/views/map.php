<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>西安美食收藏</title>
    <link rel="stylesheet" href="/css/style.css">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?? '' ?>">
    <script src="/js/map.js"></script>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>🍗 西安美食收藏</h1>
            <div class="user-info">
                <?php if (Auth::isLoggedIn()): ?>
                    <span>欢迎, <?= $_SESSION['username'] ?></span>
                    <?php if (Auth::isAdmin()): ?>
                        <a href="/admin" class="btn btn-primary">管理后台</a>
                    <?php endif; ?>
                    <a href="/logout" class="btn btn-secondary">退出</a>
                <?php else: ?>
                    <a href="/login" class="btn btn-primary">登录</a>
                <?php endif; ?>
            </div>
        </header>

        <div class="search-section">
            <select id="tagFilter" class="tag-filter">
                <option value="">所有分类</option>
                <?php foreach ($tags as $tag): ?>
                    <option value="<?= $tag['name'] ?>" style="color: <?= $tag['color'] ?>">
                        <?= htmlspecialchars($tag['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="main-content">
            <div class="business-list">
                <h3>商家列表</h3>
                <div id="businessList">
                    <?php foreach ($businesses as $business): ?>
                        <div class="business-card" data-lat="<?= $business['latitude'] ?>" data-lng="<?= $business['longitude'] ?>">
                            <h4><?= htmlspecialchars($business['name']) ?></h4>
                            <?php 
                            $tagNames = !empty($business['tag_names']) ? explode(',', $business['tag_names']) : [];
                            $tagColors = !empty($business['tag_colors']) ? explode(',', $business['tag_colors']) : [];
                            foreach ($tagNames as $index => $tagName): 
                                $color = $tagColors[$index] ?? '#3498db';
                            ?>
                                <span class="tag" style="background-color: <?= $color ?>; margin-right: 5px; margin-bottom: 5px;">
                                    <?= htmlspecialchars($tagName) ?>
                                </span>
                            <?php endforeach; ?>
                            <p><?= htmlspecialchars($business['address']) ?></p>
                            <?php if ($business['phone']): ?>
                                <p>电话: <?= htmlspecialchars($business['phone']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="map-container">
                <div id="map" style="width: 100%; height: 600px;"></div>
            </div>
        </div>
    </div>

    <script>
        // 地图初始化现在在map.js中完成
        // 搜索功能在map.js中实现
    </script>
</body>
</html>