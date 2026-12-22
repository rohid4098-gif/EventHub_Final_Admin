<?php
require_once __DIR__ . "/db.php";

// DASHBOARD COUNTS
function getDashboardCounts()
{
    $conn = connectDB();
    $counts = [];

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $row = mysqli_fetch_assoc($result);
    $counts["users"] = $row["total"];

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events");
    $row = mysqli_fetch_assoc($result);
    $counts["events"] = $row["total"];

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE status = 'Pending'");
    $row = mysqli_fetch_assoc($result);
    $counts["pending"] = $row["total"];

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
    $row = mysqli_fetch_assoc($result);
    $counts["categories"] = $row["total"];

    mysqli_close($conn);
    return $counts;
}

// USERS
function getUsers()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_close($conn);
    return $users;
}

function addUser($user)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, role, status) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $user["name"], $user["email"], $user["role"], $user["status"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function updateUserStatus($id, $status)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE users SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function deleteUser($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// EVENTS
function getEvents()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM events ORDER BY id DESC");
    $events = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $events[] = $row;
    }
    mysqli_close($conn);
    return $events;
}

function updateEventStatus($id, $status)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE events SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// CATEGORIES
function getCategories()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    mysqli_close($conn);
    return $categories;
}

function addCategory($name)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO categories (category_name) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $name);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function deleteCategory($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}
?>
