<?php
require_once 'includes/config.php';
require_once 'includes/auth_check.php';
require_once 'includes/owner_only.php';

$errors = [];
$success = "";
$full_name = $username = "";

// ---- Add new staff ----
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_staff'])) {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // ---- Validation ----
    if ($full_name === '' || strlen($full_name) < 3) {
        $errors[] = "Full name must be at least 3 characters.";
    }
    if ($username === '' || strlen($username) < 4) {
        $errors[] = "Username must be at least 4 characters.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Check if username is already taken
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username already taken. Please choose another.";
        }
        $stmt->close();
    }

    // ---- Save if no errors ----
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'staff';

        $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $hashed_password, $full_name, $role);

        if ($stmt->execute()) {
            $success = "Staff account created successfully!";
            $full_name = $username = "";
        } else {
            $errors[] = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}

// ---- Delete staff ----
if (isset($_GET['delete'])) {
    $staff_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'staff'");
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_staff.php");
    exit();
}

// ---- List all staff ----
$staff_list = $conn->query("SELECT * FROM users WHERE role = 'staff' ORDER BY id DESC");

require_once 'includes/header.php';
?>

<h1>Manage Staff</h1>

<?php if (!empty($errors)): ?>
    <ul class="error-list">
        <?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?>
    </ul>
<?php endif; ?>
<?php if ($success): ?>
    <p class="success-msg"><?php echo $success; ?></p>
<?php endif; ?>

<form method="POST" action="manage_staff.php" class="form-box needs-validation" novalidate>
    <label>Staff Full Name</label>
    <input type="text" name="full_name" minlength="3" maxlength="100"
           value="<?php echo htmlspecialchars($full_name); ?>" required>

    <label>Username</label>
    <input type="text" name="username" minlength="4" maxlength="20"
           value="<?php echo htmlspecialchars($username); ?>" required>

    <label>Password</label>
    <input type="password" name="password" minlength="6" required>

    <button type="submit" name="add_staff">Create Staff Account</button>
</form>

<h2>Staff List</h2>
<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Created On</th>
        <th>Actions</th>
    </tr>
    <?php if ($staff_list->num_rows > 0): ?>
        <?php while ($row = $staff_list->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="manage_staff.php?delete=<?php echo $row['id']; ?>" class="btn-delete"
                   onclick="return confirm('Remove this staff account?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">No staff accounts yet.</td></tr>
    <?php endif; ?>
</table>

<?php require_once 'includes/footer.php'; ?>
