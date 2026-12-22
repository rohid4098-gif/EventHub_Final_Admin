<?php
session_start();
require_once __DIR__ . "/../model/adminModel.php";
$users = getUsers();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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
    <h1>Manage Users</h1>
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
    <h2>Add New User</h2>
    <form method="POST" action="../controller/adminController.php" class="user-form">
        <input type="hidden" name="action" value="add_user">

        <label>Name</label>
        <input type="text" name="name" maxlength="100" required>

        <label>Email</label>
        <input type="email" name="email" maxlength="150" required>

        <label>Role</label>
        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="Attendee">Attendee</option>
            <option value="Organizer">Organizer</option>
            <option value="Admin">Admin</option>
        </select>

        <label>Status</label>
        <select name="status" required>
            <option value="Active">Active</option>
            <option value="Blocked">Blocked</option>
        </select>

        <button type="submit">Add User</button>
    </form>

    <h2>Existing Users</h2>
    <table>
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo htmlspecialchars($user["name"]); ?></td>
            <td><?php echo htmlspecialchars($user["email"]); ?></td>
            <td><?php echo htmlspecialchars($user["role"]); ?></td>
            <td><?php echo htmlspecialchars($user["status"]); ?></td>
            <td>
                <form method="POST" action="../controller/adminController.php" class="inline-form">
                    <input type="hidden" name="id" value="<?php echo (int)$user["id"]; ?>">
                    <?php if ($user["status"] === "Active"): ?>
                        <input type="hidden" name="action" value="block">
                        <button type="submit">Block</button>
                    <?php else: ?>
                        <input type="hidden" name="action" value="unblock">
                        <button type="submit">Unblock</button>
                    <?php endif; ?>
                </form>
                <form method="POST" action="../controller/adminController.php" class="inline-form" onsubmit="return confirmDelete();">
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="id" value="<?php echo (int)$user["id"]; ?>">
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
