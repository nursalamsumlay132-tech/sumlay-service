<?php
/*
 * Service Information System - Create Record (create.php)
 * Validates fee (>= 0, max 2 decimals) and available_slots (whole int >= 0).
 */
require_once 'config.php';

$errors = [];
$service_name = '';
$category = '';
$fee = '';
$available_slots = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $stmt = $pdo->prepare(
            'INSERT INTO services (service_name, category, fee, available_slots) VALUES (:service_name, :category, :fee, :available_slots)'
        );
        $stmt->execute([
            ':service_name' => $service_name,
            ':category' => $category,
            ':fee' => number_format((float)$fee, 2, '.', ''),
            ':available_slots' => (int)$available_slots,
        ]);

        header('Location: index.php');
        exit;
    }
}

renderPageTop('Add Service');
?>
<section class="pageHeaderBar">
    <div>
        <h1 class="pageTitle">Add New Service</h1>
        <p class="subtitleText">Enter service name, category, non-negative fee, and available slots.</p>
    </div>
    <a class="btnOutline" href="index.php">Back to List</a>
</section>

<section class="contentCard">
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

    <form method="post" action="create.php" class="formGrid" novalidate>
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
            <button class="btnPrimary" type="submit">Save Service</button>
            <a class="btnOutline" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php renderPageBottom(); ?>
