<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>关于我们 - 极软分享坞</title>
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

        /* 页面容器 */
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

        /* 关于我们页面样式 */
        .about-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 24px 16px;
        }

        .about-section {
            margin-bottom: 32px;
        }

        .about-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
        }

        .about-title i {
            margin-right: 8px;
            color: var(--primary);
        }

        .about-content {
            background: var(--bg);
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            line-height: 1.6;
            color: #666;
        }

        .about-content p {
            margin-bottom: 12px;
        }

        .feature-list {
            list-style-type: none;
        }

        .feature-list li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
        }

        .feature-list li i {
            color: var(--primary);
            margin-right: 8px;
            margin-top: 3px;
        }

        /* 联系方式样式 */
        .contact-card {
            background: var(--bg);
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
        }

        .contact-icon {
            width: 48px;
            height: 48px;
            background: rgba(0,122,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 20px;
            margin-right: 16px;
        }

        .contact-info h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 4px;
        }

        .contact-info p {
            font-size: 14px;
            color: #666;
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
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="pwa-container">
        <!-- 头部导航 -->
        <header class="pwa-header">
            <h1 class="site-logo enhanced">一梦软件网</h1>
            <div class="search-box" style="display: none;">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="搜索应用...">
            </div>
        </header>

        <!-- 关于我们内容 -->
        <main class="about-container">
            <!-- 网站简介 -->
            <section class="about-section">
                <h2 class="about-title"><i class="fas fa-info-circle"></i> 网站简介</h2>
                <div class="about-content">
                    <p>极软分享坞是一家专注于提供优质软件资源的综合性应用商店，致力于为用户提供安全、便捷、丰富的应用下载服务。我们汇集了各类正版应用、应用和工具，涵盖iOS、Android、Windows等多个平台。</p>
                    <p>自成立以来，我们始终坚持"用户至上"的服务理念，不断优化用户体验，严格筛选应用资源，确保每一款应用都经过安全检测，为用户提供绿色、纯净的下载环境。</p>
                </div>
            </section>

            <!-- 主要功能 -->
            <section class="about-section">
                <h2 class="about-title"><i class="fas fa-th-list"></i> 主要功能</h2>
                <div class="about-content">
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> 提供海量正版应用和应用，满足不同用户需求</li>
                        <li><i class="fas fa-check-circle"></i> 每日更新热门资源，及时获取最新应用动态</li>
                        <li><i class="fas fa-check-circle"></i> 智能推荐系统，根据用户喜好精准推荐</li>
                        <li><i class="fas fa-check-circle"></i> 应用分类清晰，便于快速查找所需资源</li>
                        <li><i class="fas fa-check-circle"></i> 提供详细的应用介绍和用户评价，辅助决策</li>
                        <li><i class="fas fa-check-circle"></i> 安全检测机制，确保下载应用无病毒、无恶意软件</li>
                    </ul>
                </div>
            </section>

            <!-- 优势特点 -->
            <section class="about-section">
                <h2 class="about-title"><i class="fas fa-star"></i> 优势特点</h2>
                <div class="about-content">
                    <ul class="feature-list">
                        <li><i class="fas fa-shield-alt"></i> 安全可靠：所有应用均经过多重安全检测，保障用户设备安全</li>
                        <li><i class="fas fa-bolt"></i> 高速下载：优化下载线路，提升下载速度</li>
                        <li><i class="fas fa-comments"></i> 专业客服：7×24小时在线客服，及时解决用户问题</li>
                        <li><i class="fas fa-mobile-alt"></i> 多端支持：同时支持移动端和桌面端，随时随地获取应用</li>
                        <li><i class="fas fa-trophy"></i> 优质内容：严格的应用审核机制，确保内容质量</li>
                        <li><i class="fas fa-gift"></i> 定期活动：不定期举办应用推荐和优惠活动，回馈用户</li>
                    </ul>
                </div>
            </section>

            <!-- 联系方式 -->
            <section class="about-section">
                <h2 class="about-title"><i class="fas fa-phone"></i> 联系我们</h2>
                
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-info">
                        <h3>官方邮箱</h3>
                        <p>邮箱号</p>
                    </div>
                </div>
                
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-info">
                        <h3>客服电话</h3>
                        <p>400-123-4456（工作时间：9:00-18:00）</p>
                    </div>
                </div>
                
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="contact-info">
                        <h3>在线客服</h3>
                        <p>点击网站右下角"在线客服"按钮，随时咨询</p>
                    </div>
                </div>
                
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-info">
                        <h3>公司地址</h3>
                        <p>XX市XX区XX路XX号科技大厦12层</p>
                    </div>
                </div>
            </section>
        </main>

        <!-- 底部导航 -->
        <nav class="pwa-nav">
            <a href="/index.php" class="nav-item">
                <i class="fas fa-fire nav-icon"></i>
                <span class="nav-label">热门推荐</span>
            </a>
            <a href="/fl.php" class="nav-item">
                <i class="fas fa-gamepad nav-icon"></i>
                <span class="nav-label">全部应用</span>
            </a>
            <a href="/top10.php" class="nav-item">
                <i class="fas fa-search nav-icon"></i>
                <span class="nav-label">TOP10</span>
            </a>
            <a href="#" class="nav-item active">
                <i class="fas fa-user nav-icon"></i>
                <span class="nav-label">关于我们</span>
            </a>
        </nav>
    </div>
</body>
</html>