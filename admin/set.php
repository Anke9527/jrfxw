<?php
session_start();
include 'header.php';

if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $site_title = $_POST['site_title'];
    $site_description = $_POST['site_description'];
    $site_keywords = $_POST['site_keywords'];
    $logo_text = $_POST['logo_text'];
    $new_password = $_POST['new_password'];

    // 更新基本设置
    try {
        $stmt = $pdo->prepare("UPDATE settings SET site_title = ?, site_description = ?, site_keywords = ?, logo_text = ? WHERE id = 1");
        $stmt->execute([$site_title, $site_description, $site_keywords, $logo_text]);

        // 更新密码
        if (!empty($new_password)) {
            $hashed_password = md5($new_password);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
            $stmt->execute([$hashed_password]);
        }

        $success = '设置已成功更新！';
    } catch (PDOException $e) {
        $error = "更新失败: " . $e->getMessage();
    }
}

// 获取当前设置
try {
    $stmt = $pdo->query("SELECT site_title, site_description, site_keywords, logo_text FROM settings WHERE id = 1");
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "无法获取设置: " . $e->getMessage();
}
?>

<h1>基础设置</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label for="logo_text">网站文字 Logo</label>
        <input type="text" id="logo_text" name="logo_text" class="form-control" value="<?php echo htmlspecialchars($settings['logo_text'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div class="form-group">
        <label for="site_title">网站标题</label>
        <input type="text" id="site_title" name="site_title" class="form-control" value="<?php echo htmlspecialchars($settings['site_title'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div class="form-group">
        <label for="site_description">网站描述</label>
        <input type="text" id="site_description" name="site_description" class="form-control" value="<?php echo htmlspecialchars($settings['site_description'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div class="form-group">
        <label for="site_keywords">网站关键词</label>
        <input type="text" id="site_keywords" name="site_keywords" class="form-control" value="<?php echo htmlspecialchars($settings['site_keywords'], ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    <div class="form-group">
        <label for="new_password">新密码（留空则不修改）</label>
        <input type="password" id="new_password" name="new_password" class="form-control">
    </div>
    <div class="form-group">
        <input type="submit" value="保存更改" class="btn btn-primary">
    </div>
</form>

<?php include 'footer.php'; ?>