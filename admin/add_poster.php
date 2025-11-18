<?php
include 'header.php';

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_url = '';

    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $upload_dir = '../uploads/';
        $image_path = $upload_dir . basename($image_name);

        if (move_uploaded_file($image_tmp, $image_path)) {
            $image_url = $image_path;
        } else {
            echo "图片上传失败";
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO posters (title, content, image_url) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $image_url]);
        echo "海报添加成功";
    } catch (PDOException $e) {
        echo "添加失败: " . $e->getMessage();
    }
}
?>

<div class="container mt-4">
    <h1>添加海报</h1>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">标题</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">内容</label>
            <textarea class="form-control" id="content" name="content" required></textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">上传图片</label>
            <input type="file" class="form-control" id="image" name="image">
        </div>
        <button type="submit" class="btn btn-primary">提交</button>
    </form>
</div>
<?php
// 引入公共尾部（如果有的话）
include 'footer.php';
?>
</body>
</html>