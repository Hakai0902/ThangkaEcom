
<?php 

session_start();

if (!isset($_SESSION["user"])) {
    $_SESSION["user"] = "";  // Only set to empty if it's not already set
}

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])==""){
        header("location: adminLogin.php");
    }else{
        $useremail=$_SESSION["user"];
    }

}else{
    header("location: adminLogin.php");
}


//import database
include("../db_connect.php");
$userrow = $conn->query("SELECT * from admin where email='$useremail'");
$userfetch=$userrow->fetch_assoc();
// $userpassword = $userfetch["password"];
// $userid = $userfetch["id"]

$sql = "SELECT * FROM products ";

    

    $result = $conn->query($sql);

    if (isset($_GET['remove'])) {
        $remove_id = $_GET['remove'];
    
        // Delete queries
        $deleteSql = "
            
            DELETE FROM products WHERE id = '$remove_id';
        ";
    
        // Execute multiple queries
        if (mysqli_multi_query($conn, $deleteSql)) {
            // Wait for all queries to finish
            do {
                if ($result = mysqli_store_result($conn)) {
                    mysqli_free_result($result);
                }
            } while (mysqli_next_result($conn));
    
            echo "<script>alert('Product deleted successfully.');</script>";
            header('Location: products.php?msg=Product Deleted Successfully');
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        .products {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }
        .product {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            width: 200px;
            /* height: 260px; */
        }
        .product img {
            max-width: 100%;
            height: 200px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 10px;
        }
        .product h3 {
            font-size: 18px;
            margin: 10px 0;
        }
        .product p {
            color: #333;
            font-size: 16px;
        }
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            border-radius: 10px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
        }
        .form-group input {
            width: 95%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-group button {
            padding: 10px 20px;
            background-color: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #34495e;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <div class="heading">
                <h2>products</h2>
                <button class="addbtn" id="openModal">Add New Product</button><br><br>
            </div>

            <div class="products">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "
                        <div class='product'>
                            <a href='subproducts.php?id=" . $row["id"] . "'>
                                <img src='../images/" . $row["image"] . "' alt='Image'>
                                <h3>" . $row["name"] . "</h3>
                            </a>
                            <a href='products.php?remove=" . htmlspecialchars($row['id']) . "' class='delete-btn' onclick=\"return confirm('Remove this product?');\">Remove</a>
                        </div>";
                    }
                } else {
                    echo "<p>No products found</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Add New Product</h2>
            <form action="addProduct.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="product_name">Product Name</label>
                    <input type="text" id="product_name" name="product_name" required>
                </div>
                <div class="form-group">
                    <label for="product_price">Price:</label>
                    <input type="number" name="product_price" required><br>
                </div>
                <div class="form-group">
                    <label for="product_image">Product Image</label>
                    <input type="file" id="product_image" name="product_image" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label for="product_desc">Product Description</label>
                    <input type="text" id="product_desc" name="product_desc" required>
                </div>
                <div class="form-group">
                    <button type="submit">Add Product</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        const modal = document.getElementById('productModal');
        const openModalBtn = document.getElementById('openModal');
        const closeModalBtn = document.getElementById('closeModal');

        openModalBtn.addEventListener('click', () => {
            modal.style.display = 'block';
        });

        closeModalBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        window.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>
