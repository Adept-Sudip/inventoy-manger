<?php
require_once 'includes/config.php';
require_once 'includes/auth_check.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT products.*, categories.category_name 
        FROM products 
        LEFT JOIN categories ON products.category_id = categories.id";

if ($search != '') {
    $sql .= " WHERE products.product_name LIKE ?";
}
$sql .= " ORDER BY products.id DESC";

$stmt = $conn->prepare($sql);

if ($search != '') {
    $like = "%$search%";
    $stmt->bind_param("s", $like);
}
$stmt->execute();
$result = $stmt->get_result();

require_once 'includes/header.php';
?>

<h1>All Products</h1>

<form method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search product..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="view_products.php" class="btn-link">Reset</a>
</form>

<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Supplier</th>
        <th>Actions</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr class="<?php echo ($row['quantity'] <= $row['reorder_level']) ? 'low-stock-row' : ''; ?>">
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
            <td><?php echo htmlspecialchars($row['category_name'] ?? 'N/A'); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>Rs. <?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo htmlspecialchars($row['supplier']); ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                <?php if ($_SESSION['role'] === 'owner'): ?>
                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete"
                   onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7">No products found.</td></tr>
    <?php endif; ?>
</table>

<?php require_once 'includes/footer.php'; ?>
