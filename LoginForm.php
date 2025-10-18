<?php
session_start();

$servername = "localhost";
$email = "root";
$password = "";
$dbname = "CustomerDB";

$conn = new mysqli($servername, "root", "", $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//check if user is in guest status
if (isset($_POST['guest']) && $_POST['guest'] === 'true') {
    $_SESSION['status'] = 'guest';
    header("Location: index.php"); 
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Look up the user by email
    $stmt = $conn->prepare("SELECT id, firstname, lastname, email, password FROM Users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify the password using password_verify()
        if (password_verify($password, $user['password'])) {
            
            // Save user info to the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['firstname'] . " " . $user['lastname'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['status'] = 'logged_in';

            // Redirect to a dashboard or homepage
            header("Location: index.php");
            exit();
        } else {
            header("Location: login.html?error=1");
            exit();
        }
    } else {
        header("Location: login.html?error=2");
    }

    $stmt->close();
}

$conn->close();
session_write_close();

?>