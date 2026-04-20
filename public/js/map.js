// 地图相关JavaScript功能

// 全局地图实例
var map;

// 初始化完成后执行
document.addEventListener('DOMContentLoaded', async function() {
    // 获取地图配置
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
                // 初始化地图
                map = new AMap.Map('map', {
                    zoom: 13,
                    center: [108.946465, 34.261433] // 西安钟楼中心
                });
                
                // 添加标签筛选事件监听
                const tagFilter = document.getElementById('tagFilter');
                tagFilter.addEventListener('change', searchBusinesses);
                
                // 初始加载所有商家
                searchBusinesses();
            };
            document.head.appendChild(script);
        } else {
            console.error('获取地图配置失败:', result.message);
        }
    } catch (error) {
        console.error('获取地图配置错误:', error);
    }
});

// 搜索商家
function searchBusinesses() {
    const tag = document.getElementById('tagFilter').value;
    
    // 显示加载状态
    const businessList = document.getElementById('businessList');
    businessList.innerHTML = '<div class="loading">搜索中...</div>';
    
    fetch(`/api/businesses?tag=${encodeURIComponent(tag)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateBusinessList(data.data);
                updateMapMarkers(data.data);
                
                // 显示搜索结果统计
                const resultCount = document.createElement('div');
                resultCount.className = 'result-count';
                resultCount.textContent = `找到 ${data.data.length} 个结果`;
                businessList.prepend(resultCount);
            }
        })
        .catch(error => {
            businessList.innerHTML = '<div class="error">搜索失败，请重试</div>';
            console.error('搜索错误:', error);
        });
}

function updateBusinessList(businesses) {
    const businessList = document.getElementById('businessList');
    businessList.innerHTML = '';
    
    businesses.forEach(business => {
        const card = document.createElement('div');
        card.className = 'business-card';
        // 处理多标签显示
        const tagNames = business.tag_names ? business.tag_names.split(',') : [];
        const tagColors = business.tag_colors ? business.tag_colors.split(',') : [];
        let tagsHtml = '';
        
        if (tagNames.length > 0) {
            tagNames.forEach((tagName, index) => {
                const color = tagColors[index] || '#3498db';
                tagsHtml += `<span class="tag" style="background-color: ${color}; margin-right: 5px; margin-bottom: 5px;">${tagName.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</span>`;
            });
        } else {
            tagsHtml = '<span class="tag" style="background-color: #3498db;">未分类</span>';
        }
        
        card.innerHTML = `
            <h4>${escapeHtml(business.name)}</h4>
            <div style="margin-bottom: 10px;">${tagsHtml}</div>
            <p>${escapeHtml(business.address)}</p>
            ${business.phone ? `<p>电话: ${escapeHtml(business.phone)}</p>` : ''}
            <div style="margin-top: 10px;">
                <a href="https://uri.amap.com/marker?position=${business.longitude},${business.latitude}&name=${encodeURIComponent(business.name)}&src=yourAppName&coordinate=gaode&callnative=1" 
                   target="_blank" 
                   style="display: inline-block; padding: 6px 12px; background: #ff6b6b; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600;">
                    🗺️ 高德地图导航
                </a>
            </div>
        `;
        businessList.appendChild(card);
    });
}

function updateMapMarkers(businesses) {
    // 清除现有标记
    map.clearMap();
    
    // 添加新标记
    businesses.forEach(business => {
        // 处理多标签显示 - 使用第一个标签的颜色
        const tagColors = business.tag_colors ? business.tag_colors.split(',') : [];
        const mainColor = tagColors.length > 0 ? tagColors[0] : '#3498db';
        
        const marker = new AMap.Marker({
            position: new AMap.LngLat(business.longitude, business.latitude),
            title: business.name,
            content: `<div style="background-color: ${mainColor}; padding: 8px 12px; border-radius: 6px; color: white; font-size: 14px; font-weight: bold; min-width: 80px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">${escapeHtml(business.name)}</div>`
        });
        
        // 添加点击事件 - 跳转到高德地图
        marker.on('click', function() {
            window.open(`https://uri.amap.com/marker?position=${business.longitude},${business.latitude}&name=${encodeURIComponent(business.name)}&src=yourAppName&coordinate=gaode&callnative=1`, '_blank');
        });
        
        map.add(marker);
    });
    
    // 如果有商家，调整地图中心
    if (businesses.length > 0) {
        const firstBusiness = businesses[0];
        map.setCenter(new AMap.LngLat(firstBusiness.longitude, firstBusiness.latitude));
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}