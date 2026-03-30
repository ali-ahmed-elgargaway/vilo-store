<?php
session_start();
require_once 'db.php';

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            header("Location: ../pages/register.php?error=Email already registered");
            exit();
        }

        // Register and mark as verified immediately (no OTP)
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, is_verified) VALUES (?, ?, ?, 1)");
        if ($stmt->execute([$name, $email, $password])) {
            $new_id = $conn->lastInsertId();
            $_SESSION['user_id'] = $new_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            header("Location: ../pages/index.php?msg=Welcome to VILO SHOP, " . $name . "!");
            exit();
        } else {
            header("Location: ../pages/register.php?error=Registration failed. Try again.");
            exit();
        }
    }


    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $email;
            header("Location: ../pages/index.php?msg=Welcome back to VILO SHOP, " . $user['name']);
            exit();
        } else {
            header("Location: ../pages/login.php?error=Invalid email or password");
            exit();
        }
    }
}

if ($action == 'logout' || isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../pages/index.php");
    exit();
}
?>
