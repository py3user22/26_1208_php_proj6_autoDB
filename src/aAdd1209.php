<?php
session_start();
require_once "ydbConnectTest1208.php";

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Required / length checks
    if ($name === '' || strlen($name) < 2) {
        $errors[] = 'Name must be at least 2 characters.';
    }

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (strpos($email, '@') === false || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($password === '' || strlen($password) < 4) {
        $errors[] = 'Password must be at least 4 characters.';
    }

    // Only insert if there are no validation errors
    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $passwordHash,
        ]);

        $_SESSION['success'] = 'Record added';
        header("Location: index1209.php");
        exit;
    }

    // Store errors in session and redirect back to show them cleanly
    $_SESSION['error'] = implode('<br>', $errors);
    header("Location: aAdd1209.php");
    exit;
}

// Display and clear one-time session error
if (isset($_SESSION['error'])) {
    echo '<p style="color:red;">' . htmlspecialchars($_SESSION['error']) . "</p>\n";
    unset($_SESSION['error']);
}