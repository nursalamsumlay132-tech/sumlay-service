<?php
/*
 * Service Information System - View Record (view.php)
 * Validates positive integer ID and displays all fields for one service entry.
 */
require_once 'config.php';

$id = parsePositiveId($_GET['id'] ?? '');
$record = null;

if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

renderPageTop('View Service');
?>
<section class="pageHeaderBar">
    <div>
        <h1 class="pageTitle">Service Details</h1>
        <p class="subtitleText">Complete record view from service_db.</p>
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
        <dl class="detailList">
            <div class="detailRow"><dt>ID</dt><dd><?php echo escapeHtml($record['id']); ?></dd></div>
            <div class="detailRow"><dt>Service Name</dt><dd><?php echo escapeHtml($record['service_name']); ?></dd></div>
            <div class="detailRow"><dt>Category</dt><dd><?php echo escapeHtml($record['category']); ?></dd></div>
            <div class="detailRow"><dt>Fee</dt><dd><?php echo escapeHtml(number_format((float)$record['fee'], 2)); ?></dd></div>
            <div class="detailRow"><dt>Available Slots</dt><dd><?php echo escapeHtml($record['available_slots']); ?></dd></div>
        </dl>

        <div class="actionRow">
            <a class="btnPrimary" href="edit.php?id=<?php echo escapeHtml($record['id']); ?>">Edit Record</a>
            <a class="btnOutline" href="delete.php?id=<?php echo escapeHtml($record['id']); ?>">Delete Record</a>
            <a class="btnOutline" href="index.php">Back to List</a>
        </div>
    <?php endif; ?>
</section>
<?php renderPageBottom(); ?>
