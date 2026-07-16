<?php
require_once 'includes/config.php';
require_once 'includes/auth_check.php';

$errors = [];
$message = "";
$product_name = $category_id = $quantity = $price = $supplier = "";
$reorder_level = 5;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = trim($_POST['product_name']);
    $category_id = $_POST['category_id'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $reorder_level = $_POST['reorder_level'];
    $supplier = trim($_POST['supplier']);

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

    // ---- Save if no errors ----
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO products (product_name, category_id, quantity, price, reorder_level, supplier) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siidis", $product_name, $category_id, $quantity, $price, $reorder_level, $supplier);

        if ($stmt->execute()) {
            $message = "Product added successfully!";
            $product_name = $category_id = $quantity = $price = $supplier = "";
            $reorder_level = 5;
        } else {
            $errors[] = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");

require_once 'includes/header.php';
?>

<h1>Add New Product</h1>

<?php if (!empty($errors)): ?>
    <ul class="error-list">
        <?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?>
    </ul>
<?php endif; ?>
<?php if ($message): ?>
    <p class="success-msg"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST" action="add_product.php" class="form-box needs-validation" novalidate>
    <label>Product Name</label>
    <input type="text" name="product_name" minlength="2" maxlength="150"
           value="<?php echo htmlspecialchars($product_name); ?>" required>

    <label>Category</label>
    <select name="category_id" required>
        <option value="">-- Select Category --</option>
        <?php while ($cat = $categories->fetch_assoc()): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $category_id) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Quantity</label>
    <input type="number" name="quantity" min="0" step="1" value="<?php echo htmlspecialchars($quantity); ?>" required>

    <label>Price (Rs.)</label>
    <input type="number" step="0.01" name="price" min="0" value="<?php echo htmlspecialchars($price); ?>" required>

    <label>Reorder Level (minimum stock before alert)</label>
    <input type="number" name="reorder_level" min="0" step="1" value="<?php echo htmlspecialchars($reorder_level); ?>" required>

    <label>Supplier</label>
    <input type="text" name="supplier" maxlength="100" value="<?php echo htmlspecialchars($supplier); ?>">

    <button type="submit">Add Product</button>
</form>

<?php require_once 'includes/footer.php'; ?>
