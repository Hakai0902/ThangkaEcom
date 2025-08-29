<?php
session_start();

// Admin validation
if (!isset($_SESSION["user"])) {
    header("location: adminLogin.php");
    exit();
}

// Import database connection
include("../db_connect.php");


// Handle product submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_desc = mysqli_real_escape_string($conn, $_POST['product_desc']);
    // Handle image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "../images/";
        $file_name = basename($_FILES['product_image']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
            // Insert into database
            $sql = "INSERT INTO products (name, price, image, description) 
                    VALUES ('$product_name', '$product_price', '$file_name','$product_desc')";
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Product added successfully.');</script>";
                header("location: products.php");
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            echo "<script>alert('Failed to upload product image.');</script>";
        }
    }
}
?>
