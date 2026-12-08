<?php 
session_start();
require_once "ydbConnectTest1208.php";

if ( isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password'])) {

    if ( strlen($_POST['name']) < 1 || strlen($_POST['password']) < 1 ) {
        $_SESSION['error'] = 'Missing data';
        header("Location: add1208.php");
        return;
    }

    if ( strpos($_POST['email'], '@') === false ) {
        $_SESSION['error'] = 'Missing @ in email';
        header("Location: add1208.php");
        return;
    }

    $sql ="INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute(array(
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':password' => $_POST['password']  
    ));

    $_SESSION['success'] = 'Record added';
    header('Location: index1208.php');
    return;
}

if ( isset($_POST['user_id']) && isset($_POST['delete']) ) {
    $sql = "DELETE FROM users WHERE user_id = :zip";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(':zip' => $_POST['user_id']));
    $_SESSION['success'] = 'Record deleted';
    header( 'Location: index1208.php');
    return;
}



if (isset($_SESSION['error'])) {
    echo '<p style="color:red">'.$_SESSION['error']."</p>\n";
    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    echo '<p style="color:green">'.$_SESSION['success']."</p>\n";
    unset($_SESSION['success']);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css1208.css">
    <title>Jesus Gomez -index1208 homepage</title>
</head>
<body>
    <h2>Add a New User</h2>

    <form method="POST" action="add1208.php"> 

        <p>
            Name: <input type="text" name="name">  <br><br>

            Email: <input type="text" name="email">   <br><br>

            Password: <input type="text" name="password">
        </p>
        <input type="submit" value="Add New"/>
        <a href="">Cancel</a>

    </form>
    
    <br><br>

    <div class="div1"></div>
    <div class="div2"></div> <br><br>

    <h2>Delete User</h2>

    <form method="POST" action="delete1208.php"> 

        <p>
            ID: <input type="number" name="user_id" required>  <br>
        </p>
        <input type="submit" value="Delete"/>
        <a href="index1208.php">Cancel</a>

    </form>


</body>
</html>