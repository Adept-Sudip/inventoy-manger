<?php
require_once 'includes/config.php';
require_once 'includes/auth_check.php';
require_once 'includes/owner_only.php';

$errors = [];
$message = "";
$category_name = $description = "";

// ---- Add new category ----
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description']);

    // ---- Validation ----
    if ($category_name === '' || strlen($category_name) < 2) {
        $errors[] = "Category name must be at least 2 characters.";
    }

    // Check duplicate category name
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM categories WHERE category_name = ?");
        $stmt->bind_param("s", $category_name);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = "This category already exists.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO categories (category_name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $category_name, $description);
        if ($stmt->execute()) {
            $message = "Category added successfully!";
            $category_name = $description = "";
        } else {
            $errors[] = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}

// ---- Delete category ----
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $stmt->close();
    header("Location: categories.php");
    exit();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");

require_once 'includes/header.php';
?>

<h1>Categories</h1>

<?php if (!empty($errors)): ?>
    <ul class="error-list">
        <?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?>
    </ul>
<?php endif; ?>
<?php if ($message): ?>
    <p class="success-msg"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST" action="categories.php" class="form-box needs-validation" novalidate>
    <label>Category Name</label>
    <input type="text" name="category_name" minlength="2" maxlength="100"
           value="<?php echo htmlspecialchars($category_name); ?>" required>

    <label>Description</label>
    <input type="text" name="description" maxlength="255" value="<?php echo htmlspecialchars($description); ?>">

    <button type="submit" name="add_category">Add Category</button>
</form>

<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Category Name</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    <?php if ($categories->num_rows > 0): ?>
        <?php while ($cat = $categories->fetch_assoc()): ?>
        <tr>
            <td><?php echo $cat['id']; ?></td>
            <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
            <td><?php echo htmlspecialchars($cat['description']); ?></td>
            <td>
                <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn-delete"
                   onclick="return confirm('Delete this category?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">No categories yet.</td></tr>
    <?php endif; ?>
</table>

<?php require_once 'includes/footer.php'; ?>
