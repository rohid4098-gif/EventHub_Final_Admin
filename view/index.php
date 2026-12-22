<?php
session_start();
require_once __DIR__ . "/../model/adminModel.php";
$counts = getDashboardCounts();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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
    <h1>Admin Dashboard</h1>
    <div class="cards">
        <div class="card">Total Users: <b><?php echo $counts["users"]; ?></b></div>
        <div class="card">Total Events: <b><?php echo $counts["events"]; ?></b></div>
        <div class="card">Pending Events: <b><?php echo $counts["pending"]; ?></b></div>
        <div class="card">Categories: <b><?php echo $counts["categories"]; ?></b></div>
    </div>
    <h2>Welcome, Admin</h2>
    <p>Use the menu to manage users, events and categories.</p>
</div>
</body>
</html>
