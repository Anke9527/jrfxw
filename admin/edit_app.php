<?php
session_start();
include '../config.php';
include 'header.php'; // 公共头部

// 检查用户是否登录
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // 获取应用信息
    try {
        $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
        $stmt->execute([$id]);
        $app = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "无法获取应用信息: " . $e->getMessage();
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $category_id = $_POST['category_id'];
        $name = $_POST['name'];
        $download_url = $_POST['download_url'];
        $size = $_POST['size'];

        // 上传图标
        $logo_url = $app['logo']; // 保持原有图标不变
        if (!empty($_FILES['logo']['name'])) {
            $logo_name = $_FILES['logo']['name'];
            $logo_tmp = $_FILES['logo']['tmp_name'];
            $upload_dir = '../uploads/';
            $logo_url = $upload_dir . basename($logo_name);

            if (!move_uploaded_file($logo_tmp, $logo_url)) {
                $error = "图标上传失败。";
            }
        }

        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("UPDATE applications SET category_id = ?, logo = ?, name = ?, download_link = ?, size = ? WHERE id = ?");
                $stmt->execute([$category_id, $logo_url, $name, $download_url, $size, $id]);
                $success = "应用更新成功！";
            } catch (PDOException $e) {
                $error = "更新应用失败: " . $e->getMessage();
            }
        }
    }
}

// 获取分类列表
try {
    $stmt = $pdo->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "无法获取分类列表: " . $e->getMessage();
}
?>

<h1>编辑应用</h1>
<?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
<?php if (isset($success)) { echo "<div class='alert alert-success'>$success</div>"; } ?>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="category_id" class="form-label">分类</label>
        <select id="category_id" name="category_id" class="form-select" required>
            <option value="">请选择分类</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>" <?php if ($app['category_id'] == $category['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="name" class="form-label">应用名称</label>
        <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($app['name']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="download_url" class="form-label">下载链接</label>
        <input type="url" id="download_url" name="download_url" class="form-control" value="<?php echo htmlspecialchars($app['download_link']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="size" class="form-label">应用大小</label>
        <input type="text" id="size" name="size" class="form-control" value="<?php echo htmlspecialchars($app['size']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="logo" class="form-label">上传图标</label>
        <input type="file" id="logo" name="logo" class="form-control">
        <img src="<?php echo htmlspecialchars($app['logo']); ?>" alt="当前图标" style="width: 100px; height: 100px; margin-top: 10px;">
    </div>
    <button type="submit" class="btn btn-primary">更新应用</button>
</form>

<?php include 'footer.php'; ?>