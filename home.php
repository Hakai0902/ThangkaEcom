<?php
session_start();
if (!isset($_SESSION["user"])) {
    $_SESSION["user"] = "";
}

if ($_SESSION["user"] == "") {
    header("location: login.php");
    exit();
} else {
    $useremail = $_SESSION["user"];
}

include("db_connect.php");
$userrow = $conn->query("SELECT * FROM users WHERE email='$useremail'");
$userfetch = $userrow->fetch_assoc();
$userid = $userfetch["id"];
$username = $userfetch["username"];

$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Thangka - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #7B3F00;
            --secondary-color: #d19c67;
            --accent-color: #e2cfc3;
            --light-bg: #fdf7f2;
            --dark-text: #2e2e2e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--primary-color);
            color: white;
            padding: 20px 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .logo-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin: 0;
        }

        .logo-title p {
            font-size: 14px;
            margin-top: 5px;
        }

        nav {
            display: flex;
            gap: 18px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: var(--secondary-color);
        }

        .welcome-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f2e8df;
            padding: 15px 30px;
            font-size: 16px;
            border-bottom: 1px solid #ddd;
        }

        .logout-btn {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .logout-btn:hover {
            background-color: #5c2e00;
        }

        .hero {
            background-image: url('images/arkolovely.jpg');
            background-size: cover;
            background-position: center;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .hero h1 {
            position: relative;
            color: #fff;
            font-size: 50px;
            font-family: 'Playfair Display', serif;
            padding: 20px 40px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(6px);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }

        .section {
            padding: 70px 20px;
            text-align: center;
        }

        .section h2 {
            font-size: 32px;
            color: var(--primary-color);
            font-family: 'Playfair Display', serif;
            margin-bottom: 40px;
        }

        .products {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .product {
            background: white;
            border-radius: 16px;
            width: 280px;
            padding: 20px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.15);
        }

        .product img {
            width: 100%;
            border-radius: 10px;
        }

        .product h3 {
            margin: 15px 0 5px;
            font-size: 20px;
            color: var(--primary-color);
        }

        .product p {
            color: var(--secondary-color);
            font-weight: bold;
            font-size: 16px;
        }

        .testimonial {
            font-style: italic;
            color: #533527;
        }

        footer {
            background-color: var(--primary-color);
            color: #f3e9dd;
            text-align: center;
            padding: 40px 20px;
            font-size: 14px;
        }

        footer a {
            color: #ffd6a6;
            text-decoration: none;
            margin: 0 8px;
        }

        footer a:hover {
            text-decoration: underline;
        }

       
        
    </style>
</head>
<body>
<?php include 'header.html'; ?>

<div class="hero">
    <h1>Explore the Sacred Beauty of Thangka Art</h1>
</div>

<div class="section">
    <h2>Featured Thangka Paintings</h2>
    <div class="products">
        <div class="product">
            <img src="images/thangkaa.jpg" alt="Buddha Thangka">
            <h3>Buddha Shakyamuni</h3>
            <p>Rs.120,000.00</p>
        </div>
        <div class="product">
            <img src="images/thangkab.jpg" alt="Green Tara Thangka">
            <h3>Green Tara</h3>
            <p>Rs.150,000.00</p>
        </div>
        <div class="product">
            <img src="images/thangkac.jpg" alt="Mandala Thangka">
            <h3>Mandala of Compassion</h3>
            <p>Rs.135,000.00</p>
        </div>
    </div>
</div>

<div class="section" style="background-color: #fcefe3;">
    <h2>What Our Customers Say</h2>
    <div class="products">
        <div class="product">
            <p class="testimonial">"Absolutely mesmerizing artwork. The detail in each stroke tells a story!"</p>
            <h4>- Priya, Kathmandu</h4>
        </div>
        <div class="product">
            <p class="testimonial">"These Thangka paintings bring peace and spirituality to my home."</p>
            <h4>- Sukuti, Ravibhawan</h4>
        </div>
    </div>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> The Thangka. All Rights Reserved.</p>
    <p>
        <a href="about.php">About</a> |
        <a href="contact.php">Contact</a>
    </p>
    <p>
        Follow us:
        <a href="#">Instagram</a> |
        <a href="#">Facebook</a> |
        <a href="#">YouTube</a>
    </p>
</footer>

</body>
</html>
