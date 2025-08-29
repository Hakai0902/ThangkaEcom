
<?php
session_start();
include("db_connect.php");

// Check if the user is logged in
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "") {
    header("location: login.php");
    exit();
}



// Fetch user details
$useremail = $_SESSION["user"];
$user_query = $conn->query("SELECT * FROM users WHERE email = '$useremail'");
$user_data = $user_query->fetch_assoc();
$userid= $user_data["id"];
$username=$user_data["username"];
$usercontact=$user_data["contact_number"];
$useraddress=$user_data["address"];

// Get cart data from cookie
$cart_data = isset($_COOKIE['shopping_cart']) ? json_decode($_COOKIE['shopping_cart'], true) : [];

if (empty($cart_data)) {
    echo "<script>alert('Your cart is empty!'); window.location.href = 'home.php';</script>";
    exit();
}
// Fetch cart data (assumed stored in a cookie)
$cart = isset($_COOKIE['shopping_cart']) ? json_decode($_COOKIE['shopping_cart'], true) : [];
$total_amount = array_sum(array_map(fn($item) => $item['product_price'] * $item['quantity'], $cart));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $street_name = htmlspecialchars($_POST['street_name']);
    $city_name = htmlspecialchars($_POST['city_name']);
    $contact = htmlspecialchars($_POST['contact']);
    $payment_method = $_POST['payment_method'];

    
        $_SESSION['checkout'] = [
            'street_name' => $street_name,
            'city_name' => $city_name,
            'contact' => $contact,
            'payment_method' => $payment_method,
            'total_amount' => $total_amount
        ];
        header("Location: checkout.php");
        exit();
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pre-Checkout</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f9fafc;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group select {
            cursor: pointer;
        }

        .wallet-info {
            margin: 20px 0;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            color: #2c7be5;
        }

        .btn-container {
            text-align: center;
        }

        .btn {
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn:hover {
            background-color: #218838;
        }

        .error {
            color: #e63946;
            text-align: center;
            margin-top: 10px;
        }

    </style>
</head>
<body>
    <?php include "header.html"; ?>

    <div class="container">
        <h2>Pre-Checkout Details</h2>
        <form method="POST" action="precheckout.php">
            <div class="form-group">
                <label for="street_name">Street Name</label>
                <input type="text" id="street_name" name="street_name" required placeholder="Street Address">
            </div>

            <div class="form-group">
                <label for="city_name">City Name</label>
                <input type="text" id="city_name" name="city_name" value="<?php echo $useraddress?>" required>
            </div>

            <div class="form-group">
                <label for="contact">Contact</label>
                <input type="text" id="contact" name="contact" value="<?php echo $usercontact?>" required>
            </div>

            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                    <option value="ewallet">Ewallet</option>
                </select>
            </div>

            

            <div class="btn-container">
                <button type="submit" class="btn">Proceed to Checkout</button>
            </div>
        </form>
    </div>

    <?php include "footer.html"; ?>

    <script src="script.js"></script>
</body>
</html>
