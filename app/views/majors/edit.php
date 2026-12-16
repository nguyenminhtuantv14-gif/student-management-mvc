<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-6 mx-auto">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Cập nhật Chuyên ngành</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=major-edit&id=<?= urlencode($major->major_code) ?>">
                <div class="mb-3">
                    <label class="form-label fw-bold">Mã chuyên ngành</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($major->major_code) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tên chuyên ngành</label>
                    <input type="text" name="major_name" class="form-control" value="<?= htmlspecialchars($major->major_name) ?>" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?action=majors" class="btn btn-secondary">Quay lại</a>
                    <button type="submit" class="btn btn-warning">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
