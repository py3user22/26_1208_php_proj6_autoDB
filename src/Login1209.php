<?php
session_start();
require_once 'ydbConnectTest1208.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email === '' || $password === '') {
        $_SESSION['error'] = "Email and password are required";
        header("Location: Login1209.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Missing @ in email";
        header("Location: Login1209.php");
        exit;
    }

    // Look up matching email and password directly in the users table
    $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE email = :em');
    $stmt->execute( [':em' => $email] );
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row !== false && password_verify($password, $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['success'] = "Logged in.";
        header("Location: index1209.php");
        exit;
    } else {
        $_SESSION['error'] = "Incorrect email or password";
        header("Location: Login1209.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>26.1209 Login </title>
</head>
<body>
    <p>Login page to access the index1209 after login only </p>

    <br><br><br><br>
    
    <h2><b>Please Log In</b></h2>
    <div class="div1"> 
        <?php
            if (isset($_SESSION['error'])) {
            echo '<p style="color:red">' . htmlentities($_SESSION['error']) . "</p>\n";
            unset($_SESSION['error']);
            }
        ?>
        <form method="post" action="Login1209.php">  
            <p>  
                Email:&emsp;&emsp;<input type="email" name="email" required> <br><br>
                Password:&emsp;<input type="password" name="password" id="password" required>
            </p>
            <input type="submit" class="but1" value="Log In">
            <a href="Login1209.php">Cancel</a>

        </form>
    
    </div>

</body>
</html>