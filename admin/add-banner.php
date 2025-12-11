<?php
$title = 'QuickBite - Banner';
require_once 'layout/header.php';

$banner = null;
$isEdit = false;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM banners WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $banner = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$banner) {
        $_SESSION['error'] = "Banner not found.";
        header("Location: content-management.php");
        exit;
    }
    $isEdit = true;
    $pageTitle = 'Edit Banner';
} else {
    $pageTitle = 'Add New Banner';
}
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <section class="container">

            <div class="page-header">
                <div>
                    <h1><?= $pageTitle ?></h1>
                    <p><?= $isEdit ? 'Update banner details' : 'Create a new promotional banner' ?></p>
                </div>
                <a href="content-management.php" class="btn-primary">
                    Back to Banners
                </a>
            </div>

            <div class="section-card" style="max-width: 800px; margin: 0 auto;">

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert error">
                        <?= htmlspecialchars($_SESSION['error']) ?>
                        <?php unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert success">
                        <?= htmlspecialchars($_SESSION['success']) ?>
                        <?php unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <form action="save-banner.php" method="POST" enctype="multipart/form-data">

                    <?php if ($isEdit): ?>
                        <input type="hidden" name="id" value="<?= $banner['id'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Banner Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="<?= htmlspecialchars($banner['title'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Link (Optional)</label>
                            <input type="url" name="link" value="<?= htmlspecialchars($banner['link'] ?? '') ?>" placeholder="https://yourpromo.com">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4"><?= htmlspecialchars($banner['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Display Position</label>
                            <select name="position">
                                <option value="homepage" <?= ($banner['position'] ?? 'homepage') === 'homepage' ? 'selected' : '' ?>>
                                    Homepage Slider
                                </option>
                                <option value="menu" <?= ($banner['position'] ?? '') === 'menu' ? 'selected' : '' ?>>
                                    Menu Page
                                </option>
                                <option value="order" <?= ($banner['position'] ?? '') === 'order' ? 'selected' : '' ?>>
                                    Order Confirmation
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <label class="toggle-switch <?= ($banner['active'] ?? 1) ? 'active' : '' ?>">
                                <input type="checkbox" name="active" value="1" <?= ($banner['active'] ?? 1) ? 'checked' : '' ?>>
                                <span class="slider"></span>
                                Active
                            </label>
                        </div>
                    </div>

                    </div>

                    <div class="form-group">
                        <label>Banner Image <?= $isEdit ? '' : '<span class="text-danger">*</span>' ?></label>
                        <small>Recommended size: 1200×500px • Max 2MB</small>
                        <input type="file" name="image" accept="image/*" <?= $isEdit ? '' : 'required' ?>>

                        <?php if ($isEdit && $banner['image']): ?>
                            <div style="margin-top: 1rem;">
                                <p><strong>Current Image:</strong></p>
                                <img src="../uploads/banners/<?= htmlspecialchars($banner['image']) ?>" alt="Current banner" style="max-width:100%; max-height:300px; border-radius: var(--radius); border:1px solid hsl(var(--border));">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="margin-top: 2.5rem; text-align: right;">
                        <a href="content-management.php" class="btn-outline">Cancel</a>
                        <button type="submit" class="btn-primary large">
                            <?= $isEdit ? 'Update Banner' : 'Create Banner' ?>
                        </button>
                    </div>

                </form>
            </div>

        </section>
    </main>
</div>

<?php require_once 'layout/footer.php'; ?>