<?php
mysqli_report(MYSQLI_REPORT_OFF);
// Database configuration
$servername = "localhost";
$email = "root";
$firstname = "root";
$lastname = "root";
$password = "";
$dbname = "CustomerDB";

$conn = new mysqli($servername, "root", "", $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$conn->query("CREATE TABLE IF NOT EXISTS Users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    address1 VARCHAR(255) NULL,
    address2 VARCHAR(255) NULL
)");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(empty($_POST['first-name']) || empty($_POST['last-name']) || empty($_POST['email']) || empty($_POST['password'])) {
        echo "<script>alert('❌ Please fill in all fields.'); window.location.href = 'signup.html';</script>";
        exit();
    }

    $firstname = $_POST['first-name'];
    $lastname = $_POST['last-name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO Users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)");
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
   $stmt->bind_param("ssss", $firstname, $lastname, $email, $hashed_password);

    if ($stmt->execute()) {
        session_start(); //automatically logs in user
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['firstname'] . " " . $user['lastname'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['status'] = 'logged_in';
    header("Location: index.php?success=1");
    exit();
} else {
    //place this error in signup.html
    if ($stmt->errno === 1062) {
        header("Location: signup.html?error=1");
        exit(); 
    } else {
        header("Location: signup.html?error=2");
        exit();
    }
}

    $stmt->close();
}

$conn->close();

?>