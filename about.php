<?php
session_start();
if (empty($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
$useremail = $_SESSION["user"];
include("db_connect.php");
$userrow = $conn->prepare("SELECT * FROM users WHERE email = ?");
$userrow->bind_param("s", $useremail);
$userrow->execute();
$userfetch = $userrow->get_result()->fetch_assoc();
$username = $userfetch["username"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - The Thangka</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* RESET & BASE STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #fdfaf5;
            color: #2c2c2c;
        }


        

       

        /* ABOUT SECTION */
        .about-section {
            padding: 60px 20px;
            max-width: 900px;
            margin: auto;
            background-color: #fffdf7;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .about-section h2 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #5a2c1f;
            font-family: 'Playfair Display', serif;
        }

        .about-section p {
            font-size: 18px;
            line-height: 1.7;
            color: #4b2e1a;
            margin-bottom: 20px;
        }

        .about-image {
            margin-top: 30px;
        }

        .about-image img {
            width: 100%;
            max-width: 600px;
            border-radius: 10px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

  
    </style>
</head>
<body>

<!-- HEADER -->
<?php include 'header.html'; ?>


<!-- LOGOUT -->

<!-- ABOUT CONTENT -->
<div class="about-section">
    <h2>About Us</h2>
    <p>
        Welcome to <strong>The Thangka</strong> – your gateway to the sacred world of traditional Nepali Thangka art. 
        Our mission is to preserve and promote the ancient art of Thangka painting, a profound spiritual tradition rooted in Tibetan Buddhism.
    </p>
    <p>
        Each of our artworks is meticulously hand-painted by skilled artisans from the Himalayan region, using natural pigments and age-old techniques passed down through generations. 
        We work directly with local artists and communities to ensure fair trade and cultural preservation.
    </p>
    <p>
        Whether you're a collector, spiritual seeker, or simply an admirer of fine art, we are honored to share these sacred expressions of peace, compassion, and wisdom with you.
    </p>

    <div class="about-image">
        <img src="images/thangkaf.jpg" alt="Thangka artisans at work">
    </div>
</div>

</body>
</html>
