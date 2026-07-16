<?php
require_once 'includes/config.php';
require_once 'includes/auth_check.php';

$id = $_GET['id'] ?? 0;
$errors = [];
$message = "";

// Fetch product first
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = trim($_POST['product_name']);
    $category_id = $_POST['category_id'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $reorder_level = $_POST['reorder_level'];
    $supplier = trim($_POST['supplier']);
    $product_id = $_POST['product_id'];

    // ---- Validation ----
    if ($product_name === '' || strlen($product_name) < 2) {
        $errors[] = "Product name must be at least 2 characters.";
    }
    if ($category_id === '' || !is_numeric($category_id)) {
        $errors[] = "Please select a category.";
    }
    if ($quantity === '' || !is_numeric($quantity) || $quantity < 0) {
        $errors[] = "Quantity must be a number, 0 or more.";
    }
    if ($price === '' || !is_numeric($price) || $price < 0) {
        $errors[] = "Price must be a number, 0 or more.";
    }
    if ($reorder_level === '' || !is_numeric($reorder_level) || $reorder_level < 0) {
        $errors[] = "Reorder level must be a number, 0 or more.";
    }

    if (empty($errors)) {
        $stmt2 = $conn->prepare("UPDATE products SET product_name=?, category_id=?, quantity=?, price=?, reorder_level=?, supplier=? WHERE id=?");
        $stmt2->bind_param("siidisi", $product_name, $category_id, $quantity, $price, $reorder_level, $supplier, $product_id);

        if ($stmt2->execute()) {
            $message = "Product updated successfully!";
        } else {
            $errors[] = "Error: " . $conn->error;
        }
        $stmt2->close();
    }

    // Show what the user just typed (whether saved or not)
    $product['product_name'] = $product_name;
    $product['category_id'] = $category_id;
    $product['quantity'] = $quantity;
    $product['price'] = $price;
    $product['reorder_level'] = $reorder_level;
    $product['supplier'] = $supplier;
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");

require_once 'includes/header.php';
?>

<h1>Edit Product</h1>

<?php if (!empty($errors)): ?>
    <ul class="error-list">
        <?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?>
    </ul>
<?php endif; ?>
<?php if ($message): ?>
    <p class="success-msg"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST" action="edit_product.php" class="form-box needs-validation" novalidate>
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

    <label>Product Name</label>
    <input type="text" name="product_name" minlength="2" maxlength="150"
           value="<?php echo htmlspecialchars($product['product_name']); ?>" required>

    <label>Category</label>
    <select name="category_id" required>
        <option value="">-- Select Category --</option>
        <?php while ($cat = $categories->fetch_assoc()): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Quantity</label>
    <input type="number" name="quantity" min="0" step="1" value="<?php echo htmlspecialchars($product['quantity']); ?>" required>

    <label>Price (Rs.)</label>
    <input type="number" step="0.01" name="price" min="0" value="<?php echo htmlspecialchars($product['price']); ?>" required>

    <label>Reorder Level</label>
    <input type="number" name="reorder_level" min="0" step="1" value="<?php echo htmlspecialchars($product['reorder_level']); ?>" required>

    <label>Supplier</label>
    <input type="text" name="supplier" maxlength="100" value="<?php echo htmlspecialchars($product['supplier']); ?>">

    <button type="submit">Update Product</button>
</form>

<?php require_once 'includes/footer.php'; ?>
