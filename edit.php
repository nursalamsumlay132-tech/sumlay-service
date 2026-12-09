<?php
/*
 * Service Information System - Edit Record (edit.php)
 * Loads record by positive integer ID, validates fee and slots, and updates via PDO.
 */
require_once 'config.php';

$errors = [];
$id = ($_SERVER['REQUEST_METHOD'] === 'POST')
    ? parsePositiveId($_POST['id'] ?? '')
    : parsePositiveId($_GET['id'] ?? '');

$record = null;
if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$service_name = $record ? (string)$record['service_name'] : '';
$category = $record ? (string)$record['category'] : '';
$fee = $record ? number_format((float)$record['fee'], 2, '.', '') : '';
$available_slots = $record ? (string)$record['available_slots'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    $service_name = trim((string)($_POST['service_name'] ?? ''));
    $category = trim((string)($_POST['category'] ?? ''));
    $fee = trim((string)($_POST['fee'] ?? ''));
    $available_slots = trim((string)($_POST['available_slots'] ?? ''));

    if ($service_name === '') {
        $errors[] = 'Service name is required.';
    }
    if ($category === '') {
        $errors[] = 'Category is required.';
    }
    if ($fee === '' || !preg_match('/^\d+(\.\d{1,2})?$/', $fee)) {
        $errors[] = 'Fee must be 0 or higher with at most 2 decimal places.';
    }
    if ($available_slots === '' || !preg_match('/^\d+$/', $available_slots)) {
        $errors[] = 'Available slots must be a whole number of 0 or higher.';
    }

    if (empty($errors)) {
        $updateStmt = $pdo->prepare(
            'UPDATE services SET service_name = :service_name, category = :category, fee = :fee, available_slots = :available_slots WHERE id = :id'
        );
        $updateStmt->execute([
            ':service_name' => $service_name,
            ':category' => $category,
            ':fee' => number_format((float)$fee, 2, '.', ''),
            ':available_slots' => (int)$available_slots,
            ':id' => $id,
        ]);

        header('Location: index.php');
        exit;
    }
}

renderPageTop('Edit Service');
?>
<section class="pageHeaderBar">
    <div>
        <h1 class="pageTitle">Edit Service</h1>
        <p class="subtitleText">Update service offering details, fee, and available slots.</p>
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
        <?php if (!empty($errors)): ?>
            <div class="errorBox" role="alert">
                <p>Please fix the following errors:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo escapeHtml($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="edit.php" class="formGrid" novalidate>
            <input type="hidden" name="id" value="<?php echo escapeHtml($record['id']); ?>">

            <div class="fieldGroup">
                <label class="fieldLabel" for="service_name">Service Name</label>
                <input class="fieldInput" id="service_name" name="service_name" type="text" maxlength="100" required value="<?php echo escapeHtml($service_name); ?>">
            </div>

            <div class="fieldGroup">
                <label class="fieldLabel" for="category">Category</label>
                <input class="fieldInput" id="category" name="category" type="text" maxlength="50" required value="<?php echo escapeHtml($category); ?>">
            </div>

            <div class="fieldGroup">
                <label class="fieldLabel" for="fee">Fee</label>
                <input class="fieldInput" id="fee" name="fee" type="number" min="0" step="0.01" required value="<?php echo escapeHtml($fee); ?>">
            </div>

            <div class="fieldGroup">
                <label class="fieldLabel" for="available_slots">Available Slots</label>
                <input class="fieldInput" id="available_slots" name="available_slots" type="number" min="0" step="1" required value="<?php echo escapeHtml($available_slots); ?>">
            </div>

            <div class="actionRow">
                <button class="btnPrimary" type="submit">Update Service</button>
                <a class="btnOutline" href="index.php">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php renderPageBottom(); ?>
