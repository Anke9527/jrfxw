<?php include 'header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-list me-2"></i>应用列表</h4>
                <a href="add_app.php" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> 添加新应用
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>图标</th>
                                <th>名称</th>
                                <th>分类</th>
                                <th>大小</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // 从数据库获取应用列表
                            $stmt = $pdo->query("SELECT a.*, c.name as category_name FROM applications a LEFT JOIN categories c ON a.category_id = c.id ORDER BY a.id DESC");
                            while ($app = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                            <tr>
                                <td><?php echo $app['id']; ?></td>
                                <td>
                                    <img src="../<?php echo $app['logo']; ?>" width="50" height="50" class="rounded" alt="<?php echo $app['name']; ?>">
                                </td>
                                <td><?php echo $app['name']; ?></td>
                                <td><?php echo $app['category_name']; ?></td>
                                <td><?php echo $app['size']; ?></td>
                                <td>
                                    <a href="edit_app.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo $app['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('确定要删除这个应用吗？此操作不可恢复！')) {
        window.location.href = 'delete_app.php?id=' + id;
    }
}
</script>

<?php include 'footer.php'; ?>