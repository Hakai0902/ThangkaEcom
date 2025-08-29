<?php
session_start();

// Admin validation
if (!isset($_SESSION["user"])) {
    $_SESSION["user"] = "";
}

if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "") {
        header("location: adminLogin.php");
    } else {
        $useremail = $_SESSION["user"];
    }
} else {
    header("location: adminLogin.php");
}

// Import database connection
include("../db_connect.php");

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    $allowed_status = ['Pending', 'Completed', 'Cancelled'];

    if (in_array($new_status, $allowed_status)) {
        $conn->query("UPDATE orders SET status='$new_status' WHERE order_id=$order_id");
    }
}

// Fetch orders grouped by status
$statuses = ['Pending', 'Completed', 'Cancelled'];
$orders = [];

foreach ($statuses as $status) {
    $query = $conn->query("SELECT o.order_id, o.created_at, o.total_price, o.status, u.username, u.email, o.payment_method
                           FROM orders o
                           JOIN users u ON o.uid = u.id
                           WHERE o.status = '$status'");
    $orders[$status] = $query->fetch_all(MYSQLI_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 15px;
            text-align: center;
        }

        .order-section {
            margin-bottom: 30px;
        }

        .order-section h3 {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th, table td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        select {
            padding: 5px;
            font-size: 14px;
        }

        button {
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }
/* 
        .pending {
            border-left: 4px solid orange;
        }

        .completed {
            border-left: 4px solid green;
        }

        .cancelled {
            border-left: 4px solid red;
        } */
    </style>
</head>
<body>

<div class="container">
    <h2>Order Management</h2>

    <?php foreach ($statuses as $status): ?>
    <div class="order-section <?php echo strtolower($status); ?>">
        <h3><?php echo $status; ?> Orders</h3>
        <?php if (!empty($orders[$status])): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Order Date</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th>Update Status</th>
                    <th>View</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders[$status] as $order): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                    <td><?php echo htmlspecialchars($order['username']); ?></td>
                    <td><?php echo htmlspecialchars($order['email']); ?></td>
                    <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                    <td>Rs. <?php echo number_format($order['total_price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                            <select name="status">
                                <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Completed" <?php echo $order['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    </td>
                    <td>
                        <a href="orderDetails.php?order_id=<?php echo $order['order_id']; ?>">View Details</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No <?php echo $status; ?> orders found.</p>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>

    <a href="home.php" class="back-btn">← Back to Homepage</a>
</div>

</body>
</html>