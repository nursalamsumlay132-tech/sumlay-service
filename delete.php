<?php
/*
 * Service Information System - Delete Record (delete.php)
 * Shows service_name and category on GET; deletes only on POST.
 */
require_once 'config.php';

$id = ($_SERVER['REQUEST_METHOD'] === 'POST')
    ? parsePositiveId($_POST['id'] ?? '')
    : parsePositiveId($_GET['id'] ?? '');

$record = null;
if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    $deleteStmt = $pdo->prepare('DELETE FROM services WHERE id = :id');
    $deleteStmt->execute([':id' => $id]);

    header('Location: index.php');
    exit;
}

renderPageTop('Delete Service');
?>
<section class="pageHeaderBar">
    <div>
        <h1 class="pageTitle">Delete Service</h1>
        <p class="subtitleText">Confirm permanent removal of this service record.</p>
    </div>
    <a class="btnOutline" href="index.php">Back to List</a>
</section>

<section class="contentCard">
    <?php if (!$record): ?>
        <p class="emptyState">Record not found.</p>
        <div class="actionRow">
            <a class="btnPrimary" href="index.php">Back to List</a>
        </div>
    <?php else: ?>
        <p style="margin-top: 0;">Are you sure you want to delete the following service record?</p>
        <dl class="detailList">
            <div class="detailRow"><dt>Service Name</dt><dd><?php echo escapeHtml($record['service_name']); ?></dd></div>
            <div class="detailRow"><dt>Category</dt><dd><?php echo escapeHtml($record['category']); ?></dd></div>
        </dl>

        <form method="post" action="delete.php" class="actionRow">
            <input type="hidden" name="id" value="<?php echo escapeHtml($record['id']); ?>">
            <button class="btnPrimary" type="submit">Confirm Delete</button>
            <a class="btnOutline" href="index.php">Cancel</a>
        </form>
    <?php endif; ?>
</section>
<?php renderPageBottom(); ?>
