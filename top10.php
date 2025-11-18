<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>应用商店PWA</title>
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

        /* 榜单区域 */
        .rank-container {
            padding: 16px;
            padding-bottom: 72px; /* 为底部导航留出空间 */
        }
        
        .rank-section-title {
            font-size: 20px;
            font-weight: 600;
            margin: 16px 0;
            color: var(--text);
        }
        
        .rank-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }
        
        .rank-number {
            width: 30px;
            text-align: center;
            font-size: 20px;
            font-weight: 600;
            margin-right: 16px;
        }
        
        .rank-number.top3 {
            color: var(--primary);
        }
        
        .rank-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            overflow: hidden;
            margin-right: 12px;
        }
        
        .rank-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .rank-content {
            flex: 1;
            min-width: 0;
        }
        
        .rank-title {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .rank-category {
            font-size: 12px;
            color: #666;
        }
        
        .rank-rating {
            display: flex;
            align-items: center;
            margin-top: 4px;
            color: #FFD700;
            font-size: 12px;
        }
        
        .rank-download {
            color: #666;
            font-size: 12px;
            margin-left: 8px;
        }
        
        .rank-trend {
            margin-left: 16px;
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 8px;
        }
        
        .rank-trend.up {
            background: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
        }
        
        .rank-trend.down {
            background: rgba(255, 87, 34, 0.1);
            color: #FF5722;
        }
        
        .rank-trend.unchanged {
            background: rgba(158, 158, 158, 0.1);
            color: #9E9E9E;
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
    <div class="rank-container">
        <div class="rank-section-title">游戏排行榜 Top 10</div>
        
        <div class="rank-item">
            <div class="rank-number top3">1</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=1" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">王者荣耀</div>
                <div class="rank-category">MOBA</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span class="ml-1">4.5</span>
                    <span class="rank-download">7亿+下载</span>
                </div>
            </div>
            <div class="rank-trend unchanged">--</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number top3">2</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=2" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">和平精英</div>
                <div class="rank-category">射击</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                    <span class="ml-1">4.0</span>
                    <span class="rank-download">6亿+下载</span>
                </div>
            </div>
            <div class="rank-trend up">↑1</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number top3">3</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=3" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">原神</div>
                <div class="rank-category">RPG</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span class="ml-1">4.7</span>
                    <span class="rank-download">3亿+下载</span>
                </div>
            </div>
            <div class="rank-trend down">↓1</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number">4</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=4" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">明日方舟</div>
                <div class="rank-category">策略</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                    <span class="ml-1">4.2</span>
                    <span class="rank-download">2亿+下载</span>
                </div>
            </div>
            <div class="rank-trend up">↑2</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number">5</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=5" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">第五人格</div>
                <div class="rank-category">对抗</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                    <span class="ml-1">4.1</span>
                    <span class="rank-download">2亿+下载</span>
                </div>
            </div>
            <div class="rank-trend down">↓2</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number">6</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=6" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">崩坏：星穹铁道</div>
                <div class="rank-category">RPG</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                    <span class="ml-1">4.0</span>
                    <span class="rank-download">1亿+下载</span>
                </div>
            </div>
            <div class="rank-trend up">↑3</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number">7</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=7" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">穿越火线：枪战王者</div>
                <div class="rank-category">射击</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                    <span class="ml-1">4.0</span>
                    <span class="rank-download">3亿+下载</span>
                </div>
            </div>
            <div class="rank-trend down">↓1</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number">8</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=8" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">英雄联盟手游</div>
                <div class="rank-category">MOBA</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                    <span class="ml-1">4.1</span>
                    <span class="rank-download">1亿+下载</span>
                </div>
            </div>
            <div class="rank-trend up">↑2</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number">9</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=9" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">梦幻西游</div>
                <div class="rank-category">RPG</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <i class="far fa-star"></i>
                    <span class="ml-1">3.8</span>
                    <span class="rank-download">2亿+下载</span>
                </div>
            </div>
            <div class="rank-trend down">↓1</div>
        </div>
        
        <div class="rank-item">
            <div class="rank-number">10</div>
            <div class="rank-icon">
                <img src="https://picsum.photos/200/200?random=10" alt="游戏图标">
            </div>
            <div class="rank-content">
                <div class="rank-title">植物大战僵尸2</div>
                <div class="rank-category">策略</div>
                <div class="rank-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span class="ml-1">5.0</span>
                    <span class="rank-download">1亿+下载</span>
                </div>
            </div>
            <div class="rank-trend up">↑1</div>
        </div>
    </div>

     <!-- 底部导航 -->
        <nav class="pwa-nav">
            <a href="/index.php" class="nav-item">
                <i class="fas fa-fire nav-icon"></i>
                <span class="nav-label">热门推荐</span>
            </a>
            <a href="/fl.php" class="nav-item">
                <i class="fas fa-gamepad nav-icon"></i>
                <span class="nav-label">全部游戏</span>
            </a>
            <a href="/top10.php" class="nav-item active">
                <i class="fas fa-search nav-icon"></i>
                <span class="nav-label">TOP10</span>
            </a>
            <a href="/lx.php" class="nav-item">
                <i class="fas fa-user nav-icon"></i>
                <span class="nav-label">关于我们</span>
            </a>
        </nav>
    </div>
</body>
</html>