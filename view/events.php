<?php
session_start();
require_once __DIR__ . "/../model/adminModel.php";
$events = getEvents();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Approve / Reject Events</title>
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
    <h1>Approve / Reject Events</h1>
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
    <table>
        <tr><th>Event Name</th><th>Organizer</th><th>Date</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($events as $event): ?>
        <tr>
            <td><?php echo htmlspecialchars($event["event_name"]); ?></td>
            <td><?php echo htmlspecialchars($event["organizer"]); ?></td>
            <td><?php echo htmlspecialchars($event["event_date"]); ?></td>
            <td><?php echo htmlspecialchars($event["status"]); ?></td>
            <td>
                <?php if ($event["status"] === "Pending"): ?>
                <form method="POST" action="../controller/adminController.php" class="inline-form">
                    <input type="hidden" name="action" value="approve">
                    <input type="hidden" name="id" value="<?php echo (int)$event["id"]; ?>">
                    <button type="submit">Approve</button>
                </form>
                <form method="POST" action="../controller/adminController.php" class="inline-form">
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="id" value="<?php echo (int)$event["id"]; ?>">
                    <button type="submit">Reject</button>
                </form>
                <?php else: ?> - <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
