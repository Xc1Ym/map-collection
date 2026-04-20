<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理后台 - 地图收藏系统</title>
    <link rel="stylesheet" href="/css/style.css">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?? '' ?>">
    <script src="https://webapi.amap.com/ui/1.1/main.js"></script>
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .admin-section {
            background: #ffffff;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .business-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .business-table th,
        .business-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e1e8ed;
        }
        
        .business-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .business-table tr:hover {
            background: #f8f9fa;
        }
        
        .tag-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: 600;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(231, 76, 60, 0.4);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>🏪 商家管理后台</h1>
            <div>
                <a href="/" class="btn btn-primary">返回地图</a>
                <a href="/logout" class="btn btn-secondary">退出登录</a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
            <!-- 左侧：搜索功能 -->
            <div class="admin-section">
                <h2>🔍 搜索商家</h2>
                <div class="form-group">
                    <label for="placeSearch">搜索商家:</label>
                    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                        <input type="text" id="placeSearch" placeholder="输入商家名称搜索..." style="flex: 1;">
                        <button type="button" onclick="searchPlace()" class="btn btn-search" style="white-space: nowrap;">搜索</button>
                    </div>
                </div>
                
                <!-- 搜索结果区域 -->
                <div class="form-group" style="grid-column: span 2;">
                    <label>搜索结果:</label>
                    <div id="searchResults" style="display: none; background: rgba(255, 255, 255, 0.95); padding: 15px; border-radius: 8px; margin-top: 10px; max-height: 400px; overflow-y: auto; border: 2px solid #e1e8ed;">
                        <div style="text-align: center; color: #666; padding: 20px;">搜索商家后结果将显示在这里</div>
                    </div>
                </div>
                
                </form>
            </div>

            <!-- 右侧：标签功能和地图 -->
            <div style="display: flex; flex-direction: column; gap: 25px;">
                <form id="addBusinessForm">
                <?php require_once __DIR__ . '/../core/CSRF.php'; ?>
                <?= CSRF::getTokenField() ?>
                <!-- 标签功能 -->
                <div class="admin-section">
                    <h2>🏷️ 选择分类标签</h2>
                    <div id="tagSelection" style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <?php foreach ($tags as $tag): ?>
                            <label style="display: inline-flex; align-items: center; padding: 10px 15px; border: 2px solid #e1e8ed; border-radius: 8px; cursor: pointer; transition: all 0.2s; background: white;" 
                                   onmouseover="this.style.borderColor='#3498db'; this.style.boxShadow='0 2px 8px rgba(52, 152, 219, 0.2)'" 
                                   onmouseout="this.style.borderColor='#e1e8ed'; this.style.boxShadow='none'">
                                <input type="checkbox" name="tag_ids[]" value="<?= $tag['id'] ?>" 
                                       style="margin-right: 8px; width: 16px; height: 16px;">
                                <span style="color: <?= $tag['color'] ?>; font-weight: 600; font-size: 14px;">
                                    <?= $tag['name'] ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 地图组件 -->
                <div class="admin-section">
                    <h2>🗺️ 地图选点</h2>
                    <div id="mapContainer" style="width: 100%; height: 300px; border: 2px solid #e1e8ed; border-radius: 8px;"></div>
                    <div style="margin-top: 10px; font-size: 14px; color: #666;">
                        📍 搜索商家后点击地图选择位置
                    </div>
                </div>

                <!-- 隐藏字段用于存储选中信息 -->
                <input type="hidden" id="name" name="name">
                <input type="hidden" id="address" name="address">
                <input type="hidden" id="longitude" name="longitude">
                <input type="hidden" id="latitude" name="latitude">
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">添加商家</button>
                </div>
                </form>
            </div>
        </div>

        <!-- 标签管理 -->
        <div class="admin-section">
            <h2>🏷️ 标签管理</h2>
            <form id="addTagForm" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <?php require_once __DIR__ . '/../core/CSRF.php'; ?>
                <?= CSRF::getTokenField() ?>
                <input type="text" id="tagName" placeholder="新标签名称" required style="flex: 1; padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px;">
                <input type="hidden" id="tagColor" value="#ff6b6b">
                <button type="submit" class="btn btn-primary">添加标签</button>
            </form>
            
            <div id="tagsList" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                <?php foreach ($tags as $tag): ?>
                    <div style="background: <?= $tag['color'] ?>; color: white; padding: 10px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                        <span><?= htmlspecialchars($tag['name']) ?></span>
                        <button onclick="deleteTag(<?= $tag['id'] ?>)" style="background: rgba(0,0,0,0.3); border: none; color: white; padding: 5px 10px; border-radius: 4px; cursor: pointer;">删除</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 商家列表 -->
        <div class="admin-section">
            <h2>📋 商家列表 (<?= count($businesses) ?>家)</h2>
            
            <?php if (empty($businesses)): ?>
                <p>暂无商家数据</p>
            <?php else: ?>
                <table class="business-table">
                    <thead>
                        <tr>
                            <th>商家名称</th>
                            <th>分类</th>
                            <th>地址</th>
                            <th>添加时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($businesses as $business): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($business['name']) ?></strong></td>
                                <td>
                                    <?php 
                                    $tagNames = !empty($business['tag_names']) ? explode(',', $business['tag_names']) : [];
                                    $tagColors = !empty($business['tag_colors']) ? explode(',', $business['tag_colors']) : [];
                                    foreach ($tagNames as $index => $tagName): 
                                        $color = $tagColors[$index] ?? '#3498db';
                                    ?>
                                        <span class="tag-badge" style="background-color: <?= $color ?>; margin-right: 5px; margin-bottom: 5px; display: inline-block;">
                                            <?= htmlspecialchars($tagName) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </td>
                                <td><?= htmlspecialchars($business['address']) ?></td>
                                <td><?= $business['created_at'] ?></td>
                                <td class="action-buttons">
                                    <button onclick="editBusiness(<?= $business['id'] ?>)" 
                                            style="display: inline-flex; align-items: center; padding: 8px 16px; background: linear-gradient(135deg, #4a90e2, #357abd); color: white; text-decoration: none; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; margin-right: 8px; cursor: pointer; white-space: nowrap; box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3); transition: all 0.3s ease;"
                                            onmouseover="this.style.background='linear-gradient(135deg, #357abd, #2c6aa3)'; this.style.boxShadow='0 6px 16px rgba(74, 144, 226, 0.4)'; this.style.transform='translateY(-1px)'"
                                            onmouseout="this.style.background='linear-gradient(135deg, #4a90e2, #357abd)'; this.style.boxShadow='0 4px 12px rgba(74, 144, 226, 0.3)'; this.style.transform='translateY(0)'">
                                        ✏️ 修改
                                    </button>
                                    <a href="https://uri.amap.com/marker?position=<?= $business['longitude'] ?>,<?= $business['latitude'] ?>&name=<?= urlencode($business['name']) ?>" 
                                       target="_blank" 
                                       style="display: inline-flex; align-items: center; padding: 8px 16px; background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; text-decoration: none; border-radius: 6px; font-size: 12px; font-weight: 600; margin-right: 8px; white-space: nowrap; box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3); transition: all 0.3s ease;"
                                       onmouseover="this.style.background='linear-gradient(135deg, #c0392b, #a93226)'; this.style.boxShadow='0 6px 16px rgba(231, 76, 60, 0.4)'; this.style.transform='translateY(-1px)'"
                                       onmouseout="this.style.background='linear-gradient(135deg, #e74c3c, #c0392b)'; this.style.boxShadow='0 4px 12px rgba(231, 76, 60, 0.3)'; this.style.transform='translateY(0)'">
                                        🗺️ 导航
                                    </a>
                                    <button class="btn-danger" onclick="deleteBusiness(<?= $business['id'] ?>)" style="white-space: nowrap;">
                                        删除
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // 地图实例和标记
        let adminMap = null;
        let currentMarker = null;
        let selectedLocation = null;

        // 初始化地图
        async function initMap() {
            try {
                const response = await fetch('/api/map/config');
                const result = await response.json();
                
                if (result.success) {
                    // 设置高德地图API密钥
                    window._AMapSecurityConfig = {
                        securityJsCode: result.data.apiKey
                    };
                    
                    // 动态加载高德地图JS
                    const script = document.createElement('script');
                    script.src = `https://webapi.amap.com/maps?v=${result.data.mapVersion}&key=${result.data.apiKey}`;
                    script.onload = function() {
                        adminMap = new AMap.Map('mapContainer', {
                            zoom: 13,
                            center: [108.946465, 34.261433] // 西安钟楼中心
                        });

                        // 添加点击事件监听
                        adminMap.on('click', function(e) {
                            setLocation(e.lnglat.getLng(), e.lnglat.getLat());
                            
                            // 使用逆地理编码获取地址
                            const geocoder = new AMap.Geocoder();
                            geocoder.getAddress([e.lnglat.getLng(), e.lnglat.getLat()], function(status, result) {
                                if (status === 'complete' && result.regeocode) {
                                    document.getElementById('address').value = result.regeocode.formattedAddress;
                                    document.getElementById('longitude').value = e.lnglat.getLng();
                                    document.getElementById('latitude').value = e.lnglat.getLat();
                                }
                            });
                        });
                    };
                    document.head.appendChild(script);
                } else {
                    console.error('获取地图配置失败:', result.message);
                    return;
                }
            } catch (error) {
                console.error('获取地图配置错误:', error);
                return;
            }
        }

        // 搜索地点
        function searchPlace() {
            const keyword = document.getElementById('placeSearch').value.trim();
            if (!keyword) {
                alert('请输入搜索关键词');
                return;
            }

            console.log('开始搜索:', keyword);
            
            // 显示加载状态
            const resultsContainer = document.getElementById('searchResults');
            resultsContainer.innerHTML = '<div style="text-align: center; color: #666; padding: 20px;">搜索中...</div>';
            resultsContainer.style.display = 'block';
            
            // 通过后端API搜索
            fetch(`/admin/search?q=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(data => {
                    console.log('搜索结果:', data);
                    resultsContainer.innerHTML = '';
                    
                    if (data.success && data.data && data.data.length > 0) {
                        const resultCount = document.createElement('div');
                        resultCount.style = 'font-weight: bold; margin-bottom: 15px; color: #2c3e50;';
                        resultCount.textContent = `找到 ${data.data.length} 个结果:`;
                        resultsContainer.appendChild(resultCount);
                        
                        data.data.forEach(poi => {
                            const item = document.createElement('div');
                            item.style = 'padding: 12px; margin-bottom: 10px; border: 1px solid #e1e8ed; border-radius: 6px; cursor: pointer; transition: background-color 0.2s;';
                            item.innerHTML = `
                                <div style="font-weight: bold; color: #2c3e50; margin-bottom: 5px;">${poi.name}</div>
                                <div style="font-size: 14px; color: #666;">${poi.address}</div>
                            `;
                            
                            item.addEventListener('mouseover', function() {
                                this.style.backgroundColor = '#f8f9fa';
                            });
                            
                            item.addEventListener('mouseout', function() {
                                this.style.backgroundColor = '';
                            });
                            
                            item.addEventListener('click', function() {
                                setLocation(poi.longitude, poi.latitude);
                                document.getElementById('name').value = poi.name;
                                document.getElementById('address').value = poi.name + ' - ' + poi.address;
                                document.getElementById('longitude').value = poi.longitude;
                                document.getElementById('latitude').value = poi.latitude;
                                document.getElementById('placeSearch').value = poi.name;
                                
                                // 移动地图到选中位置
                                adminMap.setCenter([poi.longitude, poi.latitude]);
                            });
                            
                            resultsContainer.appendChild(item);
                        });
                    } else {
                        resultsContainer.innerHTML = '<div style="text-align: center; color: #666; padding: 20px;">未找到相关地点</div>';
                    }
                })
                .catch(error => {
                    console.error('搜索错误:', error);
                    resultsContainer.innerHTML = '<div style="text-align: center; color: #666; padding: 20px;">搜索失败，请重试</div>';
                });
        }

        // 设置选中位置
        function setLocation(lng, lat) {
            selectedLocation = { longitude: lng, latitude: lat };
            
            // 清除现有标记
            if (currentMarker) {
                adminMap.remove(currentMarker);
            }
            
            // 添加新标记
            currentMarker = new AMap.Marker({
                position: [lng, lat],
                map: adminMap
            });
            
            // 移动地图到选中位置
            adminMap.setCenter([lng, lat]);
            
            // 更新隐藏字段
            document.getElementById('longitude').value = lng;
            document.getElementById('latitude').value = lat;
        }

        // 添加商家表单提交
        document.getElementById('addBusinessForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!selectedLocation) {
                alert('请在地图上选择位置或使用搜索功能');
                return;
            }
            
            // 验证至少选择了一个标签
            const selectedTags = Array.from(document.querySelectorAll('input[name="tag_ids[]"]:checked'));
            if (selectedTags.length === 0) {
                alert('请至少选择一个分类标签');
                return;
            }
            
            const formData = new FormData(this);
            formData.append('longitude', selectedLocation.longitude);
            formData.append('latitude', selectedLocation.latitude);
            
            // 添加选中的标签
            selectedTags.forEach(input => {
                formData.append('tag_ids[]', input.value);
            });
            
            const submitBtn = this.querySelector('button[type="submit"]');
            
            submitBtn.disabled = true;
            submitBtn.textContent = '添加中...';
            
            try {
                const response = await fetch('/admin/add', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('商家添加成功！');
                    this.reset();
                    selectedLocation = null;
                    if (currentMarker) {
                        adminMap.remove(currentMarker);
                        currentMarker = null;
                    }
                    location.reload(); // 重新加载页面
                } else {
                    alert('添加失败: ' + result.message);
                }
            } catch (error) {
                alert('网络错误，请重试');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = '添加商家';
            }
        });
        
        // 删除商家
        async function deleteBusiness(id) {
            if (!confirm('确定要删除这个商家吗？此操作不可恢复。')) {
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('id', id);
                // 添加CSRF令牌
                const csrfToken = document.querySelector('input[name="csrf_token"]');
                if (csrfToken) {
                    formData.append('csrf_token', csrfToken.value);
                }
                
                const response = await fetch('/admin/delete', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('商家删除成功！');
                    location.reload();
                } else {
                    alert('删除失败: ' + result.message);
                }
            } catch (error) {
                alert('网络错误，请重试');
            }
        }

        // 添加标签
        document.getElementById('addTagForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const name = document.getElementById('tagName').value.trim();
            const color = document.getElementById('tagColor').value;
            
            if (!name) {
                alert('请输入标签名称');
                return;
            }
            
            const formData = new FormData(this);
            formData.append('name', name);
            formData.append('color', color);
            
            try {
                const response = await fetch('/admin/tag/add', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('标签添加成功');
                    document.getElementById('tagName').value = '';
                    location.reload();
                } else {
                    alert('添加失败: ' + result.message);
                }
            } catch (error) {
                alert('网络错误，请重试');
            }
        });
        
        // 编辑商家
        async function editBusiness(id) {
            try {
                const response = await fetch(`/admin/business?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    showEditModal(result.data);
                } else {
                    alert('获取商家信息失败: ' + result.message);
                }
            } catch (error) {
                alert('网络错误，请重试');
            }
        }
        
        // 显示编辑模态框
        function showEditModal(business) {
            // 创建模态框
            const modal = document.createElement('div');
            modal.style.position = 'fixed';
            modal.style.top = '0';
            modal.style.left = '0';
            modal.style.width = '100%';
            modal.style.height = '100%';
            modal.style.backgroundColor = 'rgba(0,0,0,0.5)';
            modal.style.display = 'flex';
            modal.style.justifyContent = 'center';
            modal.style.alignItems = 'center';
            modal.style.zIndex = '1000';
            
            modal.innerHTML = `
                <div style="background: white; padding: 30px; border-radius: 15px; width: 500px; max-width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                    <h2 style="margin-bottom: 20px; color: #2c3e50;">✏️ 编辑商家</h2>
                    
                    <form id="editBusinessForm">
                        <input type="hidden" name="id" value="${business.id}">
                        <input type="hidden" name="csrf_token" value="${document.querySelector('input[name=\"csrf_token\"]').value}">
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">商家名称</label>
                            <input type="text" name="name" value="${business.name}" required 
                                   style="width: 100%; padding: 12px; border: 2px solid #e1e8ed; border-radius: 8px; font-size: 16px;">
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">地址</label>
                            <input type="text" name="address" value="${business.address}" required 
                                   style="width: 100%; padding: 12px; border: 2px solid #e1e8ed; border-radius: 8px; font-size: 16px;">
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">分类标签</label>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                ${Array.from(document.querySelectorAll('input[name="tag_ids[]"]')).map(input => {
                                    const tagId = input.value;
                                    const tagName = input.nextElementSibling.textContent.replace(/</g, '&lt;').replace(/>/g, '&gt;');
                                    const isChecked = business.tag_ids && business.tag_ids.includes(parseInt(tagId));
                                    return `
                                        <label style="display: inline-flex; align-items: center; padding: 8px 12px; border: 2px solid ${isChecked ? '#4a90e2' : '#e1e8ed'}; border-radius: 8px; cursor: pointer; background: ${isChecked ? '#f0f7ff' : 'white'}; transition: all 0.3s ease;"
                                               onmouseover="this.style.borderColor='#4a90e2'; this.style.boxShadow='0 2px 8px rgba(74, 144, 226, 0.2)'"
                                               onmouseout="this.style.borderColor='${isChecked ? '#4a90e2' : '#e1e8ed'}'; this.style.boxShadow='none'">
                                            <input type="checkbox" name="tag_ids[]" value="${tagId}" ${isChecked ? 'checked' : ''} 
                                                   style="margin-right: 8px; width: 16px; height: 16px;">
                                            ${tagName.replace(/</g, '&lt;').replace(/>/g, '&gt;')}
                                        </label>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 10px; justify-content: flex-end;">
                            <button type="button" onclick="closeEditModal()" 
                                    style="padding: 10px 20px; border: 2px solid #95a5a6; background: white; color: #95a5a6; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;"
                                    onmouseover="this.style.borderColor='#7f8c8d'; this.style.color='#7f8c8d'; this.style.transform='translateY(-1px)'"
                                    onmouseout="this.style.borderColor='#95a5a6'; this.style.color='#95a5a6'; this.style.transform='translateY(0)'">
                                取消
                            </button>
                            <button type="submit" 
                                    style="padding: 10px 20px; background: linear-gradient(135deg, #4a90e2, #357abd); color: white; border: none; border-radius: 8px; cursor: pointer; box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3); transition: all 0.3s ease;"
                                    onmouseover="this.style.background='linear-gradient(135deg, #357abd, #2c6aa3)'; this.style.boxShadow='0 6px 16px rgba(74, 144, 226, 0.4)'; this.style.transform='translateY(-1px)'"
                                    onmouseout="this.style.background='linear-gradient(135deg, #4a90e2, #357abd)'; this.style.boxShadow='0 4px 12px rgba(74, 144, 226, 0.3)'; this.style.transform='translateY(0)'">
                                保存修改
                            </button>
                        </div>
                    </form>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // 添加表单提交事件
            modal.querySelector('#editBusinessForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                await updateBusiness(this);
            });
            
            // 添加点击背景关闭事件
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeEditModal();
                }
            });
        }
        
        // 关闭编辑模态框
        function closeEditModal() {
            const modal = document.querySelector('div[style*="background-color: rgba(0,0,0,0.5)"]');
            if (modal) {
                modal.remove();
            }
        }
        
        // 更新商家信息
        async function updateBusiness(form) {
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            
            submitBtn.disabled = true;
            submitBtn.textContent = '保存中...';
            
            try {
                const response = await fetch('/admin/update', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('商家信息更新成功！');
                    closeEditModal();
                    location.reload();
                } else {
                    alert('更新失败: ' + result.message);
                }
            } catch (error) {
                alert('网络错误，请重试');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = '保存修改';
            }
        }
        
        // 删除标签
        async function deleteTag(id) {
            if (!confirm('确定要删除这个标签吗？使用此标签的商家将变为未分类。')) {
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('id', id);
                // 添加CSRF令牌
                const csrfToken = document.querySelector('input[name="csrf_token"]');
                if (csrfToken) {
                    formData.append('csrf_token', csrfToken.value);
                }
                
                const response = await fetch('/admin/tag/delete', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('标签删除成功');
                    location.reload();
                } else {
                    alert('删除失败: ' + result.message);
                }
            } catch (error) {
                alert('网络错误，请重试');
            }
        }
        
        // 页面加载完成后初始化地图
        document.addEventListener('DOMContentLoaded', async function() {
            await initMap();
            
            // 搜索框回车事件
            document.getElementById('placeSearch').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchPlace();
                }
            });
            
        });
    </script>
</body>
</html>