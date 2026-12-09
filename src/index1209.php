<?php
session_start();
require_once "ydbConnectTest1208.php";

if (isset($_SESSION['error'])) {
    echo '<p style="color:red">' . htmlspecialchars($_SESSION['error']) . "</p>\n";
    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    echo '<p style="color:green">' . htmlspecialchars($_SESSION['success']) . "</p>\n";
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css1208.css">
    <title>Jesus Gomez - index1209 homepage</title>
</head>
<body>
    <h2>Add a New User</h2>

    <form method="POST" action="aAdd1209.php">
        <p>
            Name: <input type="text" name="name" required><br><br>
            Email: <input type="email" name="email" required><br><br>
            Password: <input type="password" name="password" required>
        </p>
        <input type="submit" name="add" value="Add New">
        <a href="index1209.php">Cancel</a>
    </form>

    <br><br>

    <div class="div1"></div>
    <div class="div2"></div> <br><br>

    <h2>Delete User</h2>

    <form method="POST" action="dDelete1209.php">
        <p>
            ID: <input type="number" name="user_id" required><br>
        </p>
        <input type="submit" name="delete" value="Delete">
        <a href="index1209.php">Cancel</a>
    </form>
</body>
</html>