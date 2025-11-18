<?php
// config.php
$host = 'localhost';  // 数据库主机
$db = 'rjk_wujitalk_top';  // 数据库名称
$user = 'rjk_wujitalk_top';  // 用户名
$pass = 'MZA7seyztf3DN54f';  // 密码

// 创建数据库连接
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // 设置PDO错误模式为异常
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}
?>