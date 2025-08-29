
<?php
session_start();

if (!isset($_SESSION["user"])) {
    $_SESSION["user"] = "";  // Only set to empty if it's not already set
}

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" ){
        header("location: login.php");
    }else{
        $useremail=$_SESSION["user"];
    }
}else{
    header("location: login.php");
}

include("db_connect.php");
    $userrow = $conn->query("SELECT * from users where email='$useremail'");
    $userfetch=$userrow->fetch_assoc();
    $userid= $userfetch["id"];
    $username=$userfetch["username"];


// Retrieve cart data from cookies
$cart_data = isset($_COOKIE['shopping_cart']) ? json_decode($_COOKIE['shopping_cart'], true) : [];
$total_amount = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
}

body {
    background-color: #fff; /* Optional */
}

/* This makes the main content take the available space */
main {
    flex: 1;
}
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
            text-align: center;
        }
        th, td {
            padding: 10px;
        }
        th {
            background-color: #f4f4f4;
        }
        .checkout-btn {
            display: block;
            background-color: #28a745;
            color: white;
            text-align: center;
            padding: 10px;
            margin: 20px auto;
            width: 200px;
            border: none;
            cursor: pointer;
        }

    </style>
</head>
<body>
    <?php include "header.html"; ?>
    <main>

    <h2 style="margin-top:40px"><center>Your Shopping Cart</h2>

    <?php if (!empty($cart_data)): ?>
        <table>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
            <?php foreach ($cart_data as $item): 
                $item_total = $item['product_price'] * $item['quantity'];
                $total_amount += $item_total;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                <td>Rs. <?php echo number_format($item['product_price'], 2); ?></td>
                <td><?php echo intval($item['quantity']); ?></td>
                <td>Rs. <?php echo number_format($item_total, 2); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="3">Total Amount</th>
                <th>Rs. <?php echo number_format($total_amount, 2); ?></th>
            </tr>
        </table>
        <button class="checkout-btn" onclick="window.location.href='precheckout.php'">Proceed to Checkout</button>
    <?php else: ?>
        <p><center>Your cart is empty!</p>
    <?php endif; ?>

    </main>
    <?php include('footer.html'); ?>

    
  <script src="script.js"></script>
</body>
</html>
