<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>应用商店PWA</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <style>
        :root {
            --primary: #007AFF;
            --secondary: #FF3B30;
            --accent: #FFD700;
            --bg: #ffffff;
            --text: #1C1C1E;
            --border: #E5E5EA;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif;
        }

        body {
            background: var(--bg);
            -webkit-tap-highlight-color: transparent;
        }

        /* PWA容器 */
        .pwa-container {
            max-width: 100%;
            min-height: 100vh;
            margin: 0 auto;
            padding-bottom: 72px;
        }

        /* 文字Logo导航栏 */
        .pwa-header {
            position: sticky;
            top: 0;
            background: var(--bg);
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            z-index: 100;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* 文字Logo基础样式 */
        .site-logo {
            font-family: 'Microsoft YaHei', 'PingFang SC', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: #2c3e50;
            text-decoration: none;
            position: relative;
            letter-spacing: 2px;
            line-height: 1.2;
        }

        /* 文字Logo特效版 */
        .site-logo.enhanced {
            background: linear-gradient(135deg, #2c3e50 30%, #3498db 70%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 4px rgba(45,85,135,0.1);
            transition: all 0.3s ease;
        }

        /* 悬停动画 */
        .site-logo.enhanced:hover {
            transform: scale(1.02);
            text-shadow: 0 4px 8px rgba(45,85,135,0.15);
        }

        /* 搜索框 */
        .search-box {
            display: flex;
            align-items: center;
            background: #f2f2f7;
            border-radius: 12px;
            padding: 8px 12px;
            flex: 1;
            max-width: 300px;
            margin-left: 16px;
        }
        
        .search-box input {
            border: none;
            background: transparent;
            width: 100%;
            padding: 4px;
            font-size: 14px;
        }
        
        .search-box input:focus {
            outline: none;
        }
        
        .search-box i {
            color: #8e8e93;
            margin-right: 8px;
        }

        /* 动态横幅增强 */
        .promo-banner {
            background: linear-gradient(135deg, var(--secondary), #FF9500);
            margin: 16px;
            border-radius: 16px;
            padding: 18px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(255,59,48,0.2);
        }
        
        .banner-sparkle {
            position: absolute;
            right: -30px;
            top: -30px;
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.15);
            transform: rotate(45deg);
        }

       

        /* 热门推荐标题 */
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
            padding: 16px 16px 8px;
        }

        /* 应用卡片3.0 */
        .app-card {
            display: flex;
            align-items: center;
            padding: 16px;
            margin: 8px 16px;
            background: var(--bg);
            border-radius: 18px;
            transition: transform 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        
        .app-card:active {
            transform: scale(0.98);
        }
        
        .app-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: #f0f0f0;
            margin-right: 16px;
            flex-shrink: 0;
            overflow: hidden;
        }
        
        .app-content {
            flex: 1;
            min-width: 0;
        }
        
        .app-title {
            font-size: 17px;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }
        
        .app-badge {
            background: var(--accent);
            color: #664B00;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 4px;
            margin-left: 8px;
        }
        
        .app-desc {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .app-stats {
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 12px;
        }
        
        .install-btn {
            background: var(--primary);
            color: white;
            padding: 10px 24px;
            border-radius: 24px;
            border: none;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,122,255,0.2);
        }
        
        .install-btn:active {
            transform: scale(0.95);
        }

        /* 底部导航3.0 */
        .pwa-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bg);
            display: flex;
            justify-content: space-around;
            padding: 12px 0;
            border-top: 1px solid var(--border);
            box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #666;
            padding: 8px;
            border-radius: 12px;
            transition: all 0.2s;
        }
        
        .nav-item.active {
            color: var(--primary);
            background: rgba(0,122,255,0.08);
        }
        
        .nav-icon {
            font-size: 22px;
            margin-bottom: 4px;
        }
        
        .nav-label {
            font-size: 12px;
            font-weight: 500;
        }

        /* 加载动画 */
        .skeleton {
            animation: skeleton-loading 1.5s linear infinite alternate;
            background: #f0f0f0;
            border-radius: 8px;
        }
        
        @keyframes skeleton-loading {
            0% { opacity: 0.6; }
            100% { opacity: 1; }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="pwa-container">
        <header class="pwa-header">
            <h1 class="site-logo enhanced">一梦软件网</h1>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="搜索应用...">
            </div>
        </header>

        <!-- 促销横幅 -->
        <div class="promo-banner">
            <div class="banner-sparkle"></div>
            <h2>热门推荐</h2>
            <p>某某某仙游· 限时优惠1折起</p>
        </div>

        <h2 class="section-title">热门推荐</h2>

        <!-- 应用列表 -->
        <div id="app-list"></div>

        <!-- 底部导航 -->
        <nav class="pwa-nav">
            <a href="/index.php" class="nav-item active">
                <i class="fas fa-fire nav-icon"></i>
                <span class="nav-label">热门推荐</span>
            </a>
            <a href="/fl.php" class="nav-item">
                <i class="fas fa-gamepad nav-icon"></i>
                <span class="nav-label">全部游戏</span>
            </a>
            <a href="/top10.php" class="nav-item">
                <i class="fas fa-search nav-icon"></i>
                <span class="nav-label">TOP10</span>
            </a>
            <a href="/lx.php" class="nav-item">
                <i class="fas fa-user nav-icon"></i>
                <span class="nav-label">关于我们</span>
            </a>
        </nav>
    </div>

    <script>
        // 注册Service Worker
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(registration => {
                        console.log('ServiceWorker注册成功');
                    })
                    .catch(err => {
                        console.log('ServiceWorker注册失败:', err);
                    });
            });
        }

        // 显示安装提示
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            showInstallPrompt();
        });

        function showInstallPrompt() {
            if(deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then(choiceResult => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('用户同意安装');
                    }
                    deferredPrompt = null;
                });
            }
        }

        // 模拟应用数据
        const apps = [
            {
                id: 1,
                name: "豆包AI",
                icon: "https://picsum.photos/64/64?random=1",
                badge: "编辑推荐",
                description: "智能聊天与问答助手",
                downloads: "4.5亿次安装",
                size: "96MB"
            },
            {
                id: 2,
                name: "影音播放器",
                icon: "https://picsum.photos/64/64?random=2",
                badge: "热门",
                description: "高清视频播放与管理",
                downloads: "3.2亿次安装",
                size: "128MB"
            },
            {
                id: 3,
                name: "社交空间",
                icon: "https://picsum.photos/64/64?random=3",
                badge: "新品",
                description: "分享生活的社交平台",
                downloads: "2.8亿次安装",
                size: "85MB"
            },
            {
                id: 4,
                name: "游戏中心",
                icon: "https://picsum.photos/64/64?random=4",
                badge: "畅销",
                description: "热门游戏集合平台",
                downloads: "5.1亿次安装",
                size: "156MB"
            },
            {
                id: 5,
                name: "效率工具包",
                icon: "https://picsum.photos/64/64?random=5",
                badge: "实用",
                description: "多功能办公效率工具",
                downloads: "1.9亿次安装",
                size: "72MB"
            }
        ];

        // 渲染应用列表
        function renderAppList() {
            const appList = document.getElementById('app-list');
            appList.innerHTML = '';
            
            apps.forEach(app => {
                const appCard = document.createElement('div');
                appCard.className = 'app-card';
                
                appCard.innerHTML = `
                    <div class="app-icon">
                        <img src="${app.icon}" alt="${app.name}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="app-content">
                        <div class="app-title">
                            ${app.name}
                            <span class="app-badge">${app.badge}</span>
                        </div>
                        <div class="app-desc">${app.description}</div>
                        <div class="app-stats">
                            <span>↓${app.downloads}</span>
                            <span>${app.size}</span>
                        </div>
                    </div>
                    <button class="install-btn">获取</button>
                `;
                
                appList.appendChild(appCard);
            });
        }

        // 分类标签切换
        const categoryTabs = document.querySelectorAll('.category-tab');
        categoryTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // 移除所有标签的active类
                categoryTabs.forEach(t => t.classList.remove('active'));
                // 为当前点击的标签添加active类
                tab.classList.add('active');
                
                // 这里可以根据分类筛选应用
                // 简单模拟加载效果
                const appList = document.getElementById('app-list');
                appList.innerHTML = '';
                
                // 骨架屏加载效果
                for (let i = 0; i < 5; i++) {
                    const skeletonCard = document.createElement('div');
                    skeletonCard.className = 'app-card';
                    
                    skeletonCard.innerHTML = `
                        <div class="app-icon skeleton"></div>
                        <div class="app-content">
                            <div class="app-title">
                                <div class="skeleton" style="width: 80px; height: 20px;"></div>
                                <span class="app-badge skeleton" style="width: 40px; height: 18px;"></span>
                            </div>
                            <div class="app-desc skeleton" style="width: 150px; height: 16px; margin-top: 8px;"></div>
                            <div class="app-stats">
                                <span class="skeleton" style="width: 70px; height: 14px;"></span>
                                <span class="skeleton" style="width: 40px; height: 14px;"></span>
                            </div>
                        </div>
                        <button class="install-btn skeleton" style="width: 80px; height: 40px;"></button>
                    `;
                    
                    appList.appendChild(skeletonCard);
                }
                
                // 模拟加载延迟
                setTimeout(() => {
                    renderAppList();
                }, 800);
            });
        });

        // 页面加载时渲染应用列表
        window.addEventListener('load', renderAppList);
    </script>
</body>
</html>
    