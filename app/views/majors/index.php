<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-uppercase">Danh sách Chuyên ngành</h3>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm chuyên ngành</a>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 20%;">Mã chuyên ngành</th>
                        <th style="width: 55%;">Tên chuyên ngành</th>
                        <th style="width: 25%;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($majors)): ?>
                        <?php foreach ($majors as $m): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($m['major_code']) ?></td>
                                <td><?= htmlspecialchars($m['major_name']) ?></td>
                                <td class="text-center">
                                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                        <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Xóa chuyên ngành này sẽ xóa toàn bộ lớp và sinh viên thuộc ngành. Bạn chắc chắn muốn xóa?');">Xóa</a>
                                    <?php else: ?>
                                        <span class="text-muted small">Chỉ xem</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center py-3 text-muted">Chưa có dữ liệu chuyên ngành.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
