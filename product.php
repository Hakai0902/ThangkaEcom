<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "") {
    header("location: login.php");
    exit();
}

$useremail = $_SESSION["user"];

// Include database connection
include("db_connect.php");

// Fetch user information
$user_query = $conn->query("SELECT * FROM users WHERE email = '$useremail'");
$user_data = $user_query->fetch_assoc();
$username = $user_data["username"];

// Fetch product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details
$product_query = $conn->query("SELECT * FROM products WHERE id = $product_id");
if ($product_query->num_rows > 0) {
    $product = $product_query->fetch_assoc();
} else {
    echo "Product not found.";
    exit();
}

$cart_data = isset($_COOKIE['shopping_cart']) ? json_decode($_COOKIE['shopping_cart'], true) : [];

// Handle Add to Cart logic (without stock system)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_to_cart"])) {
    $product_id = intval($_POST["hidden_id"]);
    $product_name = $_POST["hidden_name"];
    $product_price = floatval($_POST["hidden_price"]);

    $cart_data = isset($_COOKIE['shopping_cart']) ? json_decode($_COOKIE['shopping_cart'], true) : [];
    $existing_product_index = array_search($product_id, array_column($cart_data, 'product_id'));

    if ($existing_product_index !== false) {
        // If product exists in cart, increase quantity by 1
        $cart_data[$existing_product_index]['quantity'] += 1;
        echo "<script>alert('Product quantity updated in the cart.');</script>";
    } else {
        // Add new product to cart with quantity = 1
        $cart_data[] = [
            "product_id" => $product_id,
            "product_name" => $product_name,
            "product_price" => $product_price,
            "quantity" => 1
        ];
        echo "<script>alert('Product added to cart successfully!');</script>";
    }

    // Save updated cart in cookies
    setcookie("shopping_cart", json_encode($cart_data), time() + (86400 * 30), "/");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product["name"]); ?> - Product Details</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Same CSS as your original */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background-color: #f8f8f8; color: #333; line-height: 1.6; }
        .product-container { max-width: 1200px; margin: 20px auto; padding: 20px; background: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 8px; }
        .info-container { display: flex; flex-wrap: wrap; gap: 20px; }
        .info-container .left { flex: 1; max-width: 500px; text-align: center; }
        .info-container .p-image { max-width: 400px; height: auto; border-radius: 8px; border: 1px solid #ddd; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); max-height: 80vh; min-height: 40vh; }
        .info-container .right { flex: 1; padding: 10px 20px; }
        .info-container h2 { font-size: 28px; margin-bottom: 10px; color: #444; }
        .info-container .price { font-size: 22px; color: #e63946; margin: 10px 0; }
        .desc, .feature { margin: 20px 0; }
        .desc h3, .feature h3 { font-size: 20px; margin-bottom: 10px; color: #444; }
        .desc p { font-size: 16px; line-height: 1.6; color: #666; }
        .feature ul { list-style-type: disc; margin-left: 20px; color: #444; }
        .feature li { margin-bottom: 5px; font-size: 16px; }
        form { margin-top: 20px; }
        .add-to-cart { background-color: #28a745; color: #fff; padding: 8px 16px; font-size: 16px; border: none; border-radius: 4px; cursor: pointer; transition: background 0.3s; }
        .add-to-cart:hover { background-color: #218838; }
        @media (max-width: 768px) {
            .info-container { flex-direction: column; }
            .info-container .left, .info-container .right { max-width: 100%; }
        }
    </style>
</head>
<body>
    <?php include "header.html"; ?>

    <div class="product-container">
        <div class="info-container">
            <div class="left">
                <img src="./images/<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     class="p-image">
            </div>
            <div class="right">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <p class="price">Price: Rs.<?php echo htmlspecialchars($product['price']); ?></p>

                <div class="desc">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <?php if (!empty($product['features'])): ?>
                <div class="feature">
                    <h3>Features</h3>
                    <ul>
                        <?php
                        $features = explode('!', $product['features']);
                        foreach ($features as $feature) {
                            if (trim($feature) !== "") {
                                echo "<li>" . htmlspecialchars($feature) . "</li>";
                            }
                        }
                        ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="post" action="">
                    <input type="hidden" name="hidden_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="hidden_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                    <input type="hidden" name="hidden_price" value="<?php echo $product['price']; ?>">
                    <button type="submit" name="add_to_cart" class="add-to-cart">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <?php include("footer.html"); ?>
    <script src="script.js"></script>
</body>
</html>
