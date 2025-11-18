<?php include 'header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>添加新应用</h4>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">应用分类</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">请选择分类</option>
                                    <?php
                                    // 从数据库获取分类列表
                                    $stmt = $pdo->query("SELECT id, name FROM categories");
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">应用名称</label>
                                <input type="text" class="form-control" id="name" name="name" required placeholder="请输入应用名称">
                            </div>

                            <div class="mb-3">
                                <label for="size" class="form-label">应用大小</label>
                                <input type="text" class="form-control" id="size" name="size" required placeholder="例如：128MB">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="logo" class="form-label">应用图标</label>
                                <input type="file" class="form-control" id="logo" name="logo" accept="image/*" required>
                                <div class="form-text">建议尺寸：200x200px，支持jpg、png格式</div>
                            </div>

                            <div class="mb-3">
                                <label for="download_link" class="form-label">下载链接</label>
                                <input type="url" class="form-control" id="download_link" name="download_link" required placeholder="https://...">
                            </div>

                            <div class="mb-3">
                                <label for="backup_download_link" class="form-label">备用下载链接（可选）</label>
                                <input type="url" class="form-control" id="backup_download_link" name="backup_download_link" placeholder="https://...">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">应用描述</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="请输入应用简介..."></textarea>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> 保存应用
                            </button>
                            <a href="apps_list.php" class="btn btn-secondary ms-2">
                                <i class="fas fa-arrow-left me-1"></i> 返回列表
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>