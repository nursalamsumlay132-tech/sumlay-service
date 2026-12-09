<?php
/*
 * Service Information System - Record List (index.php)
 * Lists all service records newest first (ORDER BY id DESC) with 2-decimal fee formatting.
 */
require_once 'config.php';

$stmt = $pdo->query('SELECT id, service_name, category, fee, available_slots FROM services ORDER BY id DESC');
$records = $stmt->fetchAll();

renderPageTop('Service List');
?>
<section class="pageHeaderBar">
    <div>
        <h1 class="pageTitle">Service Information System</h1>
        <p class="subtitleText">Manage service listings, categories, two-decimal fees, and available slot counts.</p>
    </div>
    <a class="btnPrimary" href="create.php">Add New Service</a>
</section>

<section class="contentCard" aria-label="Service records">
    <?php if (empty($records)): ?>
        <p class="emptyState">No records found.</p>
    <?php else: ?>
        <div class="tableWrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Service Name</th>
                        <th>Category</th>
                        <th>Fee</th>
                        <th>Available Slots</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?php echo escapeHtml($record['id']); ?></td>
                            <td><?php echo escapeHtml($record['service_name']); ?></td>
                            <td><?php echo escapeHtml($record['category']); ?></td>
                            <td><?php echo escapeHtml(number_format((float)$record['fee'], 2)); ?></td>
                            <td><?php echo escapeHtml($record['available_slots']); ?></td>
                            <td>
                                <div class="rowActions">
                                    <a class="actionLink" href="view.php?id=<?php echo escapeHtml($record['id']); ?>">View</a>
                                    <a class="actionLink" href="edit.php?id=<?php echo escapeHtml($record['id']); ?>">Edit</a>
                                    <a class="actionLink" href="delete.php?id=<?php echo escapeHtml($record['id']); ?>">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php renderPageBottom(); ?>
