<?php
include 'header.php';

// 获取服务器信息
$server_info = [
    '服务器软件' => $_SERVER['SERVER_SOFTWARE'],
    'PHP 版本' => phpversion(),
    '服务器地址' => $_SERVER['SERVER_ADDR'],
    '文档根目录' => $_SERVER['DOCUMENT_ROOT']
];

// 查询海报数量
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM posters");
    $poster_count = $stmt->fetchColumn();
} catch (PDOException $e) {
    echo "数据库查询失败: " . $e->getMessage();
}
?>

<div class="container mt-4">
    <h1>后台管理首页</h1>
    <p>当前共有 <strong><?php echo $poster_count; ?></strong> 条海报。</p>

    <h2>服务器信息</h2>
    <ul>
        <?php foreach ($server_info as $info => $value): ?>
            <li><?php echo "$info: $value"; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php
// 引入公共尾部（如果有的话）
include 'footer.php';
?>
</body>
</html>