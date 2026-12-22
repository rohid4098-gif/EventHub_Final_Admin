<?php
session_start();
require_once __DIR__ . "/../model/adminModel.php";

$action = $_POST["action"] ?? "";
$page = $_POST["page"] ?? "users";

if ($action === "add_user") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $status = trim($_POST["status"] ?? "Active");
    $errors = [];

    if ($name === "") {
        $errors[] = "Name is required.";
    } elseif (strlen($name) > 100) {
        $errors[] = "Name must be 100 characters or less.";
    }

    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } elseif (strlen($email) > 150) {
        $errors[] = "Email must be 150 characters or less.";
    }

    if (!in_array($role, ["Attendee", "Organizer", "Admin"], true)) {
        $errors[] = "Please select a valid role.";
    }

    if (!in_array($status, ["Active", "Blocked"], true)) {
        $errors[] = "Please select a valid status.";
    }

    if (empty($errors)) {
        $user = ["name" => $name, "email" => $email, "role" => $role, "status" => $status];
        if (addUser($user)) {
            $_SESSION["success"] = "User added successfully.";
        } else {
            $_SESSION["errors"] = ["Could not add user. This email may already exist."];
        }
    } else {
        $_SESSION["errors"] = $errors;
    }

    header("Location: ../view/users.php");
    exit();
}

if ($action === "block" || $action === "unblock") {
    $id = (int)($_POST["id"] ?? 0);
    $status = ($action === "block") ? "Blocked" : "Active";

    if ($id > 0 && updateUserStatus($id, $status)) {
        $_SESSION["success"] = "User status updated successfully.";
    } else {
        $_SESSION["errors"] = ["Could not update user status."];
    }
    header("Location: ../view/users.php");
    exit();
}

if ($action === "delete_user") {
    $id = (int)($_POST["id"] ?? 0);
    if ($id > 0 && deleteUser($id)) {
        $_SESSION["success"] = "User deleted successfully.";
    } else {
        $_SESSION["errors"] = ["Could not delete user."];
    }
    header("Location: ../view/users.php");
    exit();
}

if ($action === "approve" || $action === "reject") {
    $id = (int)($_POST["id"] ?? 0);
    $status = ($action === "approve") ? "Approved" : "Rejected";
    if ($id > 0 && updateEventStatus($id, $status)) {
        $_SESSION["success"] = "Event status updated successfully.";
    } else {
        $_SESSION["errors"] = ["Could not update event status."];
    }
    header("Location: ../view/events.php");
    exit();
}

if ($action === "add_category") {
    $name = trim($_POST["category_name"] ?? "");
    $errors = [];
    if ($name === "") {
        $errors[] = "Category name is required.";
    } elseif (strlen($name) > 50) {
        $errors[] = "Category name must be 50 characters or less.";
    }

    if (empty($errors)) {
        if (addCategory($name)) {
            $_SESSION["success"] = "Category added successfully.";
        } else {
            $_SESSION["errors"] = ["Could not add category. It may already exist."];
        }
    } else {
        $_SESSION["errors"] = $errors;
    }
    header("Location: ../view/categories.php");
    exit();
}

if ($action === "delete_category") {
    $id = (int)($_POST["id"] ?? 0);
    if ($id > 0 && deleteCategory($id)) {
        $_SESSION["success"] = "Category deleted successfully.";
    } else {
        $_SESSION["errors"] = ["Could not delete category."];
    }
    header("Location: ../view/categories.php");
    exit();
}

header("Location: ../view/index.php");
exit();
?>
