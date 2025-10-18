<?php

$servername = "localhost";
$email = "root";
$password = "";
$dbname = "CustomerDB";

$conn = new mysqli($servername, "root", "", $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->select_db($dbname);

$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    customer_id INT(11) NOT NULL,
    shipping_id INT(11) NOT NULL,
    order_date DATETIME NOT NULL,
    status VARCHAR(50) NOT NULL,
    product VARCHAR(255) NOT NULL,
    quantity INT(11) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    shipping_method VARCHAR(100),
    payment_method VARCHAR(100),
    FOREIGN KEY (customer_id) REFERENCES Users(id),
    FOREIGN KEY (shipping_id) REFERENCES Addresses(id)
)";
$conn->query($sql);

session_start();

$data = json_decode(file_get_contents("php://input"), true);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_SESSION['user_id'];

    $shipping_query = $conn->prepare("SELECT id FROM Addresses WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$shipping_query->bind_param("i", $customer_id);
$shipping_query->execute();
$shipping_result = $shipping_query->get_result();

if ($shipping_result->num_rows > 0) {
    $shipping_row = $shipping_result->fetch_assoc();
    $shipping_id = $shipping_row['id'];
} else {
    http_response_code(400);
    echo json_encode(["message" => "No shipping address found for this user"]);
    exit;
}

    $order_date = date('Y-m-d H:i:s');
    $status = 'Pending';
    $product = $data['product'];
    $quantity = $data['quantity'];
    $price = $data['price'];
    $total = $quantity * $price;
    $shipping_method = $data['shipping_method'];
    $payment_method = $data['payment_method'];

    $stmt = $conn->prepare("INSERT INTO orders (customer_id, shipping_id, order_date, status, product, quantity, price, total, shipping_method, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssiddss", $customer_id, $shipping_id, $order_date, $status, $product, $quantity, $price, $total, $shipping_method, $payment_method);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Order placed successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to place order"]);
    }

    $stmt->close();
}
?>