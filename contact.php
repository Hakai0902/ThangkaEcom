<?php
session_start();
if (empty($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$useremail = $_SESSION["user"];
include("db_connect.php");

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $useremail);
$stmt->execute();
$userfetch = $stmt->get_result()->fetch_assoc();
$username = $userfetch["username"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - The Thangka</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fdfaf5;
            color: #2c2c2c;
        }

        

        

        .contact-section {
            padding: 60px 20px;
            max-width: 900px;
            margin: auto;
            background-color: #fff9ef;
        }

        .contact-section h2 {
            text-align: center;
            font-size: 32px;
            color: #5a2c1f;
            margin-bottom: 30px;
        }

        .contact-info, .contact-form {
            margin-bottom: 40px;
        }

        .contact-info p {
            font-size: 18px;
            line-height: 1.6;
            color: #4b2e1a;
        }

        .contact-form form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .contact-form input, .contact-form textarea {
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ddd2b8;
            border-radius: 8px;
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .contact-form button {
            background-color: #a31f1f;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            align-self: flex-start;
        }

        .contact-form button:hover {
            background-color: #d94f30;
        }
    </style>
</head>
<body>

<?php include 'header.html'; ?>


<div class="contact-section">
    <h2>Contact Us</h2>

    <div class="contact-info">
        <p><strong>Email:</strong> support@thethangka.com</p>
        <p><strong>Phone:</strong> +977 9818000001</p>
        <p><strong>Location:</strong> Patan Durbar Square, Lalitpur, Nepal</p>
        <p>We’re happy to answer any questions you have about our artworks, shipping, or custom orders. Drop us a message below and we’ll get back to you as soon as possible.</p>
    </div>

    <div class="contact-form">
        <form action="send_message.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message..." required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</div>

</body>
</html>
