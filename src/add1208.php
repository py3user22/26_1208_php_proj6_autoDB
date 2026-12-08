<?php 
session_start();
require_once "ydbConnectTest1208.php";


//create global variables 
$errors = [];
$name = '';
$email = '';



// validate inputs 
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password'])) {

    // validate --check if x>1 chars 
    if (strlen($_POST['name']) < 1 || strlen($_POST['password']) <1) {
        $_SESSION['error'] = "Too short inputs";
        header("Location: add1208.php");
        return;
    }

    // validate --check if @ symbol    
    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Missing the @ symbol";
        header("Location: add1208.php");
        return;        
    }
}



//check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // validate inputs --name field
    if ($name === '') { $errors['name'] = 'Name required'; };

    // validate inputs --email field
    if ($email === '') { $errors['email'] = 'Email required'; 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $errors['email'] = 'Enter a valid email required'; 
    };

    // if no errors, save to database 
    // create database code here
    $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute(array(    
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':password' => $_POST['password']
    ));
    $_SESSION['success'] = 'Record added';
    header("Location: index1208.php");
    return;  
}


if ( isset($_SESSION['error']) ) {
    echo '<p sytle="color:red">'.$_SESSION['error']."</p>\n";
}
