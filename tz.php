<?php
// 获取下载链接
$download_link = isset($_GET['link']) ? $_GET['link'] : '#';
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>安全提示</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 600px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            text-align: center;
        }
        .container img {
            width: 80px;
            margin-bottom: 20px;
        }
        .alert-icon {
            font-size: 50px;
            color: #f8d7da;
            margin-bottom: 20px;
        }
        .btn-confirm {
            background-color: #28a745;
            color: white;
        }
        .btn-cancel {
            background-color: #dc3545;
            color: white;
        }
        .btn-confirm:hover,
        .btn-cancel:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="alert-icon">
            <i class="bi bi-shield-exclamation"></i>
        </div>
        <h1>软件库提示</h1>
        <p>你将要访问以下链接：</p>
        <div class="alert alert-info">
            <strong>链接：</strong> <?php echo htmlspecialchars($download_link); ?>
        </div>
        <p>请确保该链接是可信的。点击“继续访问”以下载应用，或点击“取消”返回。</p>
        <a href="<?php echo htmlspecialchars($download_link); ?>" class="btn btn-confirm btn-lg">
            继续访问
            <i class="bi bi-check-circle"></i>
        </a>
        <a href="index.php" class="btn btn-cancel btn-lg">
            取消
            <i class="bi bi-x-circle"></i>
        </a>
    </div>

</body>
</html>