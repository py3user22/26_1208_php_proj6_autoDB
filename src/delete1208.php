<?php 
session_start();
require_once "ydbConnectTest1208.php";

if ( isset($_POST['delete']) && isset($_POST['user_id'])) { 

    $sql = "DELETE FROM users WHERE user_id = :zip";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(':zip' => $_POST['user_id'] ));
    $_SESSION['success'] = 'Record deleted';
    header('Location: index1208.php');
    return;
}

// make sure user_id is present
if (!isset($_GET['user_id'])) {
    $_SESSION['error'] = "Missing user_id";
    header('Location: index1208.php');
    return;
}

$stmt = $pdo->prepare("SELECT name, user_id FROM users WHERE user_id = :xyz");
$stmt->execute(array(":xyz" => $_GET['user_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row === false) {
    $_SESSION['error'] = 'Bad value for user_id';
    header('Location: index1208.php');
    return;    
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
    
    <p>Confirm: Deleting <?= htmlentities($row['name']) ?>  </p>

        <form method="POST">

            <input type="hidden" name="user_id" value="<?= htmlentities($row['user_id']) ?>">
            <input type="submit" value="Delete" name="delete">
            <a href="index1208.php">Cancel</a>

        </form>

</body>
</html>