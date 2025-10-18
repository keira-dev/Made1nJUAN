<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "CustomerDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Create table with user_id
$conn->query("CREATE TABLE IF NOT EXISTS Addresses (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    phonenumber VARCHAR(20) NOT NULL,
    address1 VARCHAR(255) NOT NULL,
    address2 VARCHAR(255) NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id)
)");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ✅ Get logged-in user's ID from session
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        echo "<script>alert('You must be logged in to save an address.'); window.location.href='login.html';</script>";
        exit();
    }
    $phonenumber = $_POST['phone'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $postalcode = $_POST['postalCode'];
    $country = $_POST['country'];

    // ✅ Include user_id in insert
    $stmt = $conn->prepare("INSERT INTO Addresses (user_id, phonenumber, address1, address2, city, state, postal_code, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $user_id, $phonenumber, $address1, $address2, $city, $state, $postalcode, $country);

    if ($stmt->execute()) {
        header("Location: Adress.html?success=1");
        exit();
    } else {
        header("Location: Adress.html?error=1");
        exit();
    }



    $stmt->close();
}

$conn->close();
session_write_close();
?>
