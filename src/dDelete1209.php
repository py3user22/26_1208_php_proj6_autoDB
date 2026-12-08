<?php
session_start();
require_once "ydbConnectTest1208.php";

// 1. Handle confirmed POST deletion
if (isset($_POST['delete']) && isset($_POST['user_id'])) {
    $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

    if (!$userId) {
        $_SESSION['error'] = 'Bad value for user_id';
        header('Location: index1208.php');
        exit;
    }

    $sql = "DELETE FROM users WHERE user_id = :zip";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':zip' => $userId]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success'] = 'Record deleted';
    } else {
        $_SESSION['error'] = 'Record not found';
    }

    header('Location: index1208.php');
    exit;
}

// 2. Make sure user_id is present on GET
if (!isset($_GET['user_id'])) {
    $_SESSION['error'] = "Missing user_id";
    header('Location: index1208.php');
    exit;
}

$userId = filter_input(INPUT_GET, 'user_id', FILTER_VALIDATE_INT);
if (!$userId) {
    $_SESSION['error'] = 'Bad value for user_id';
    header('Location: index1208.php');
    exit;
}

$stmt = $pdo->prepare("SELECT name, user_id FROM users WHERE user_id = :xyz");
$stmt->execute([":xyz" => $userId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row === false) {
    $_SESSION['error'] = 'Bad value for user_id';
    header('Location: index1208.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jesus Gomez - delete page</title>
</head>
<body>
    <p>Confirm: Deleting <?= htmlentities($row['name'], ENT_QUOTES, 'UTF-8') ?></p>

    <form method="POST">
        <input type="hidden" name="user_id" value="<?= htmlentities((string)$row['user_id'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="submit" value="Delete" name="delete">
        <a href="index1208.php">Cancel</a>
    </form>
</body>
</html>