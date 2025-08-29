<?php
session_start();

if (!isset($_SESSION["user"])) {
    $_SESSION["user"] = "";  // Only set to empty if it's not already set
}

if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "") {
        header("location: login.php");
        exit();
    } else {
        $useremail = $_SESSION["user"];
    }
} else {
    header("location: login.php");
    exit();
}

include("db_connect.php");

// Fetch user details
$userrow = $conn->query("SELECT * from users where email='$useremail'");
$userfetch = $userrow->fetch_assoc();
$userid = $userfetch["id"];
$username = $userfetch["username"];

$product_query = $conn->query("SELECT * FROM products ");


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - <?php echo htmlspecialchars($subcategory_name); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "header.html"; ?>

<section class="shop">
    <h2>Products</h2>
    <div class="products">
        <?php
        if ($product_query->num_rows > 0) {
            while ($row = $product_query->fetch_assoc()) {
                echo "
                <div class='product'>
                    <a href='product.php?id=" . $row['id'] . "'>
                        <img src='./images/" . htmlspecialchars($row["image"]) . "' alt='" . htmlspecialchars($row["name"]) . "'></a>
                    <h3>" . htmlspecialchars($row["name"]) . "</h3>
                    <p>Price: Rs. " . htmlspecialchars($row["price"]) . "</p>
                    <form method='post' action=''>
    <input type='hidden' name='hidden_id' value='" . htmlspecialchars($row["id"]) . "'>
    <input type='hidden' name='hidden_name' value='" . htmlspecialchars($row["name"]) . "'>
    <input type='hidden' name='hidden_price' value='" . htmlspecialchars($row["price"]) . "'> 
</form>

                </div>";
            }
        } else {
            echo "<p>No products found</p>";
        }
        ?>
    </div>
</section>

<?php include('footer.html'); ?>
<script src="script.js"></script>
</body>
</html>