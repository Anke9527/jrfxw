<?php
session_start();
include 'config.php';

// 检查是否有搜索请求
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// 构建查询
$sql = "SELECT a.*, c.name AS category_name 
        FROM applications a 
        LEFT JOIN categories c ON a.category_id = c.id 
        WHERE 1=1"; // 优化查询结构

$params = [];

if (!empty($search)) {
    $sql .= " AND a.name LIKE :search";
    $params['search'] = "%$search%";
}

if (!empty($category) && $category != '全部') {
    $sql .= " AND c.name = :category";
    $params['category'] = $category;
}

// 添加排序
$sql .= " ORDER BY a.id DESC";

// 获取应用列表
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "无法获取应用列表: " . $e->getMessage();
    $applications = [];
}

// 获取分类列表
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "无法获取分类列表: " . $e->getMessage();
    $categories = [];
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>游戏中心 - 一梦软件网</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <style>
        :root {
            --primary: #007AFF;
            --secondary: #FF3B30;
            --accent: #FFD700;
            --bg: #ffffff;
            --text: #1C1C1E;
            --border: #E5E5EA;
            --game-bg: #f8f9fa;
            --game-card: #ffffff;
            --game-primary: #165DFF;
            --game-secondary: #FF4D4F;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif;
        }

        body {
            background: var(--game-bg);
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
            justify-content: center;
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

        /* 搜索框样式 */
        .search-container {
            padding: 16px;
            background: var(--game-bg);
        }

        .search-box {
            display: flex;
            align-items: center;
            background: var(--bg);
            border-radius: 24px;
            padding: 8px 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .search-icon {
            color: #888;
            margin-right: 8px;
        }

        .search-input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 16px;
            background: transparent;
        }

        /* 游戏分类标签 */
        .game-tags {
            display: flex;
            overflow-x: auto;
            padding: 8px 16px;
            gap: 8px;
            background: var(--game-bg);
            -webkit-overflow-scrolling: touch;
        }

        .game-tags::-webkit-scrollbar {
            display: none;
        }

        .tag-item {
            background: var(--bg);
            color: var(--text);
            padding: 8px 16px;
            border-radius: 24px;
            white-space: nowrap;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: all 0.2s;
        }

        .tag-item.active {
            background: var(--game-primary);
            color: white;
        }

        /* 游戏卡片 */
        .game-card {
            display: flex;
            align-items: center;
            padding: 16px;
            margin: 8px 16px;
            background: var(--game-card);
            border-radius: 18px;
            transition: transform 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .game-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .game-icon {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            background: #f0f0f0;
            margin-right: 16px;
            flex-shrink: 0;
            overflow: hidden;
            position: relative;
        }

        .game-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .game-icon:hover img {
            transform: scale(1.1);
        }

        .game-badge {
            position: absolute;
            bottom: 0;
            right: 0;
            background: var(--game-secondary);
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px 0 16px 0;
        }

        .game-content {
            flex: 1;
            min-width: 0;
        }

        .game-title {
            font-size: 17px;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }

        .game-rating {
            display: flex;
            align-items: center;
            color: var(--accent);
            font-size: 14px;
            margin-bottom: 4px;
        }

        .game-desc {
            color: #666;
            font-size: 13px;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .game-stats {
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 12px;
        }

        .download-btn {
            background: var(--game-primary);
            color: white;
            padding: 10px 24px;
            border-radius: 24px;
            border: none;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(22, 93, 255, 0.2);
        }

        .download-btn:hover {
            background: #0F46CC;
            box-shadow: 0 6px 16px rgba(22, 93, 255, 0.3);
        }

        /* 游戏推荐横幅 */
        .game-banner {
            margin: 16px;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            height: 180px;
            transition: transform 0.3s ease;
        }

        .game-banner:hover {
            transform: translateY(-2px);
        }

        .game-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .game-banner:hover img {
            transform: scale(1.05);
        }

        .banner-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            padding: 16px;
            color: white;
        }

        .banner-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .banner-desc {
            font-size: 14px;
            opacity: 0.8;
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
        
        .nav-item:hover {
            background: rgba(0,0,0,0.05);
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

        /* 无结果提示 */
        .no-results {
            padding: 40px 20px;
            text-align: center;
            color: #666;
        }

        .no-results i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #ccc;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="pwa-container">
        <header class="pwa-header">
            <h1 class="site-logo enhanced">一梦软件网</h1>
        </header>

        <!-- 搜索框 -->
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="搜索游戏..." value="<?= htmlspecialchars($search) ?>">
                <button class="search-button" onclick="searchGames()">
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- 游戏分类标签 -->
        <div class="game-tags">
            <div class="tag-item <?= empty($category) ? 'active' : '' ?>" data-category="">全部</div>
            <?php foreach ($categories as $cat): ?>
                <div class="tag-item <?= $category == $cat['name'] ? 'active' : '' ?>" data-category="<?= htmlspecialchars($cat['name']) ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 游戏推荐横幅 -->
        <div class="game-banner">
            <img src="/uploads/1.png" alt="游戏推荐">
            <div class="banner-overlay">
                <div class="banner-title">热门游戏推荐</div>
                <div class="banner-desc">限时折扣，畅玩不停</div>
            </div>
        </div>

<!-- 动态生成应用卡片 -->
<div class="game-list">
    <?php if (!empty($applications)): ?>
        <?php foreach ($applications as $app): ?>
            <div class="game-card">
                <div class="game-icon">
                    <img src="<?php echo htmlspecialchars($app['logo'] ?? ''); ?>" alt="<?php echo htmlspecialchars($app['name'] ?? ''); ?>">
                    <?php if (!empty($app['badge'])): ?>
                        <div class="game-badge"><?php echo htmlspecialchars($app['badge']); ?></div>
                    <?php endif; ?>
                </div>
                <div class="game-content">
                    <div class="game-title"><?php echo htmlspecialchars($app['name'] ?? ''); ?></div>
                    <!-- 移除评分相关代码 -->
                    <div class="game-desc"><?php echo htmlspecialchars($app['description'] ?? ''); ?></div>
                    <div class="game-stats">
                        <span>大小：<?php echo htmlspecialchars($app['size'] ?? ''); ?></span>
                        <span><?php echo htmlspecialchars($app['downloads'] ?? '0'); ?> 下载</span>
                    </div>
                </div>
                <a href="tz.php?link=<?php echo urlencode($app['download_link'] ?? ''); ?>" class="download-btn">
                    下载
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-results">
            <i class="fas fa-gamepad"></i>
            <p>没有找到匹配的游戏</p>
            <p class="small">尝试使用不同的关键词或类别进行搜索</p>
        </div>
    <?php endif; ?>
</div>

        <!-- 底部导航 -->
        <nav class="pwa-nav">
            <a href="/index.php" class="nav-item">
                <i class="fas fa-fire nav-icon"></i>
                <span class="nav-label">热门推荐</span>
            </a>
            <a href="/fl.php" class="nav-item active">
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
            // 可以在这里添加自定义安装按钮
        });

        // 标签切换功能
        const tagItems = document.querySelectorAll('.tag-item');
        tagItems.forEach(tag => {
            tag.addEventListener('click', () => {
                // 更新标签样式
                tagItems.forEach(t => t.classList.remove('active'));
                tag.classList.add('active');
                
                // 获取选中的分类
                const category = tag.getAttribute('data-category');
                
                // 更新URL并刷新页面
                updateUrlAndReload(category);
            });
        });

        // 搜索功能
        document.querySelector('.search-input').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                searchGames();
            }
        });

        function searchGames() {
            const searchValue = document.querySelector('.search-input').value.trim();
            updateUrlAndReload('', searchValue);
        }

        // 更新URL并刷新页面
        function updateUrlAndReload(category = '', search = '') {
            const params = new URLSearchParams();
            
            if (category) params.set('category', category);
            if (search) params.set('search', search);
            
            const newUrl = `${window.location.pathname}?${params.toString()}`;
            window.location.href = newUrl;
        }

        // 平滑滚动
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>