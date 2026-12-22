<?php
session_start();
require_once __DIR__ . "/../model/adminModel.php";
$categories = getCategories();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="sidebar">
  <h2>EventHub</h2>
  <a href="index.php">Dashboard</a>
  <a href="users.php">Manage Users</a>
  <a href="events.php">Approve Events</a>
  <a href="categories.php">Categories</a>
</div>
<div class="main">
    <h1>Manage Categories</h1>
<?php
if (isset($_SESSION["success"])) {
    echo '<p class="success">' . htmlspecialchars($_SESSION["success"]) . '</p>';
    unset($_SESSION["success"]);
}
if (isset($_SESSION["errors"])) {
    foreach ($_SESSION["errors"] as $error) {
        echo '<p class="error">' . htmlspecialchars($error) . '</p>';
    }
    unset($_SESSION["errors"]);
}
?>
    <h3>Add New Category</h3>
    <form method="POST" action="../controller/adminController.php">
        <input type="hidden" name="action" value="add_category">
        <input type="text" name="category_name" maxlength="50" placeholder="Enter category name" required>
        <button type="submit">Add Category</button>
    </form>
    <br>
    <table>
        <tr><th>Category Name</th><th>Action</th></tr>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?php echo htmlspecialchars($category["category_name"]); ?></td>
            <td>
                <form method="POST" action="../controller/adminController.php" class="inline-form" onsubmit="return confirmDelete();">
                    <input type="hidden" name="action" value="delete_category">
                    <input type="hidden" name="id" value="<?php echo (int)$category["id"]; ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<script src="../script.js"></script>
</body>
</html>
