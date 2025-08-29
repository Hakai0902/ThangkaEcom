<?php 
session_start();

if (!isset($_SESSION["user"])) {
    $_SESSION["user"] = "";  
}

if (isset($_SESSION["user"])) {
    if ($_SESSION["user"] == "") {
        header("location: login.php");
        exit();
    } else {
        $useremail = $_SESSION["user"];
    }
} else {
    header("location: login.php");
    exit();
}

// Import database
include("db_connect.php");

// Fetch user details
$userrow = $conn->query("SELECT * FROM users WHERE email='$useremail'");
$userfetch = $userrow->fetch_assoc();
$userid = $userfetch["id"];
$username = $userfetch["username"];

// Validate precheckout session data
if (!isset($_SESSION['checkout'])) {
    echo "<script>alert('Checkout session expired or invalid.'); window.location.href = 'home.php';</script>";
    exit();
}

// Retrieve precheckout details
$street_name = $_SESSION['checkout']['street_name'];
$city_name = $_SESSION['checkout']['city_name'];
$payment_method = $_SESSION['checkout']['payment_method'];
$total_amount = $_SESSION['checkout']['total_amount'];
$contact = $_SESSION['checkout']['contact']; // Fetch contact from session

// Validate contact
if (empty($contact) || !preg_match('/^\d{10}$/', $contact)) {
    echo "<script>alert('Invalid contact number. Please provide a valid 10-digit number.'); window.location.href = 'precheckout.php';</script>";
    exit();
}

// Get cart data from cookie
$cart_data = isset($_COOKIE['shopping_cart']) ? json_decode($_COOKIE['shopping_cart'], true) : [];

if (empty($cart_data)) {
    echo "<script>alert('Your cart is empty!'); window.location.href = 'index.php';</script>";
    exit();
}

// Wallet payment verification
if ($payment_method === 'ewallet') {
    if ($wallet_balance < $total_amount) {
        echo "<script>alert('Insufficient wallet balance. Please choose another payment method.'); window.location.href = 'precheckout.php';</script>";
        exit();
    }
}

// Process each cart item (without stock checks)
foreach ($cart_data as $item) {
    $product_id = $item['product_id'];
    $quantity = intval($item['quantity']);
    $product_price = floatval($item['product_price']);
    $total_price = $product_price * $quantity;

    // Insert the order into the database
    $stmt = $conn->prepare("INSERT INTO orders (uid, pid, quantity, total_price, street_name, city_name, payment_method, status, contact) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', ?)");
    $stmt->bind_param("iiidssss", $userid, $product_id, $quantity, $total_price, $street_name, $city_name, $payment_method, $contact);
    $stmt->execute();
}



// Clear the cart cookie and checkout session after successful checkout
setcookie('shopping_cart', '', time() - 3600, '/'); // Clear cart cookie
unset($_SESSION['checkout']); // Clear precheckout session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Success</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f9fafc; }
        .container { max-width: 600px; margin: 50px auto; padding: 20px; text-align: center; border: 1px solid #ddd; border-radius: 10px; background: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        h1 { color: #2ecc71; }
        p { font-size: 16px; margin: 10px 0; }
        .payment-method { font-weight: bold; color: #2980b9; }
        .btn { margin-top: 20px; text-decoration: none; color: #fff; background: #3498db; padding: 10px 20px; border-radius: 5px; display: inline-block; }
        .btn:hover { background: #2980b9; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 Order Placed Successfully!</h1>
        <p>Thank you, <strong><?php echo htmlspecialchars($username); ?></strong>, for your order.</p>
        <p><strong>Total Amount:</strong> Rs. <?php echo number_format($total_amount, 2); ?></p>
        <p>Payment Method: <span class="payment-method"><?php echo strtoupper($payment_method); ?></span></p>
        <p>Contact: <?php echo htmlspecialchars($contact); ?></p>
        <a href="home.php" class="btn">Return to Home</a>
    </div>
</body>
</html>
