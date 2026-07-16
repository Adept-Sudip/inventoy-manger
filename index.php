<?php
require_once 'includes/config.php';
require_once 'includes/auth_check.php';

$total_products = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];

$total_qty = $conn->query("SELECT SUM(quantity) AS total FROM products")->fetch_assoc()['total'];
$total_qty = $total_qty ? $total_qty : 0;

$total_value = $conn->query("SELECT SUM(quantity * price) AS total FROM products")->fetch_assoc()['total'];
$total_value = $total_value ? $total_value : 0;

$low_stock = $conn->query("SELECT * FROM products WHERE quantity <= reorder_level ORDER BY quantity ASC");

require_once 'includes/header.php';
?>

<h1>Dashboard</h1>

<div class="cards">
    <div class="card">
        <h3>Total Products</h3>
        <p><?php echo $total_products; ?></p>
    </div>
    <div class="card">
        <h3>Total Stock Quantity</h3>
        <p><?php echo $total_qty; ?></p>
    </div>
    <div class="card">
        <h3>Total Inventory Value</h3>
        <p>Rs. <?php echo number_format($total_value, 2); ?></p>
    </div>
</div>

<h2>⚠️ Low Stock Alert</h2>
<table class="data-table">
    <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Reorder Level</th>
    </tr>
    <?php if ($low_stock->num_rows > 0): ?>
        <?php while ($row = $low_stock->fetch_assoc()): ?>
        <tr class="low-stock-row">
            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['reorder_level']; ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="3">No low stock items. All good!</td></tr>
    <?php endif; ?>
</table>

<?php require_once 'includes/footer.php'; ?>
