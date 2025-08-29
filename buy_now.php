<?php
session_start();
include("db_connect.php");

if (empty($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$useremail = $_SESSION["user"];
$userRes = $conn->query("SELECT * FROM users WHERE email='$useremail'");
$user = $userRes->fetch_assoc();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product.");
}

$productId = (int)$_GET['id'];
$productRes = $conn->query("SELECT * FROM products WHERE id=$productId");
$product = $productRes->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Here you’d normally insert order into a database
    // For now, we’ll just confirm the action
    echo "<script>alert('Order placed for {$product['name']}!'); window.location='products.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Now - <?= htmlspecialchars($product['name']) ?></title>
    <style>
        body { font-family: 'Segoe UI'; background:#fdfaf5; margin:0; }
        .container { max-width:600px; margin:50px auto; background:#fff9ef; padding:30px; border-radius:10px; }
        img { width:100%; max-height:300px; object-fit:contain; border-radius:10px; }
        h2, p { text-align:center; }
        form { text-align:center; }
        button { background:#b22222; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#d94f30; }
    </style>
</head>
<body>

<div class="container">
    <h2>Buy Now: <?= htmlspecialchars($product['name']) ?></h2>
    <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    <p><strong>Price:</strong> Rs.<?= number_format($product['price'], 2) ?></p>
    <form method="POST">
        <button type="submit">Confirm Purchase</button>
    </form>
</div>

</body>
</html>
