<?php
session_start();
include_once 'db_connect.php';

$message = '';
$error = '<label for="promter" class="form-label"></label>';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo 'Email or Password is empty!';
        exit;
    } else {
        $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
        if ($result->num_rows == 1) {
            $_SESSION['user'] = $email;
            header('Location: home.php');
            exit();
        } else {
            $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
        }
    }
}

if (isset($_POST['register'])) {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contact = $_POST['contact_number'];
    $address = $_POST['address'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $count_email = mysqli_num_rows($result);

    $sql = "SELECT * FROM users WHERE contact_number='$contact'";
    $result = mysqli_query($conn, $sql);
    $count_contact = mysqli_num_rows($result);

    if ($count_email == 0 && $count_contact == 0) {
        $sql = "INSERT INTO users (email, password, username, contact_number, address) VALUES ('$email', '$password', '$name', '$contact', '$address')";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            header("Location: home.php");
            exit();
        }
    } else {
        if ($count_email > 0) {
            echo '<script>
                alert("Email already exists!");
                window.location.href="login.php";
            </script>';
        }
        if ($count_contact > 0) {
            echo '<script>
                alert("Phone Number already exists!");
                window.location.href="login.php";
            </script>';
        }
    }
}
?>

<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Platin', Times, serif;
    }
    html{
        scroll-behavior: smooth;

    }
    
    .conntainer {
        width: 100%;
        height: 100%;
        background-image: linear-gradient(rgba(0,0,50,0.8),rgba(0,0,50,0.8)), url('images/bg3.jpg');
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .form-box {
        width: 90%;
        max-width: 450px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        padding: 50px 60px 70px;
        text-align: center;
    }

    .form-box h1 {
        font-size: 30px;
        margin-bottom: 60px;
        color: #3c00a0;
        position: relative;
    }

    .form-box h1::after {
        content: '';
        width: 30px;
        height: 4px;
        border-radius: 3px;
        background: #3c00a0;
        position: absolute;
        bottom: -12px;
        left: 50%;
        transform: translateX(-50%);
    }

    .input-field {
        background: #eaeaea;
        margin: 15px 0;
        border-radius: 3px;
        display: flex;
        align-items: center;
        max-height: 65px;
        transition: max-height 0.5s;
        overflow: hidden;
    }

    input {
        width: 100%;
        background: transparent;
        border: 0;
        outline: 0;
        padding: 18px 15px;
    }

    form p {
        text-align: left;
        font-size: 13px;
        margin-bottom: 20px;
    }

    form p a {
        text-decoration: none;
        color: #3c00a0;
    }

    .btn-field {
        width: 100%;
        display: flex;
        justify-content: space-between;
    }

    .btn-field button {
        flex-basis: 48%;
        background: #3c00a0;
        color: #fff;
        height: 40px;
        border-radius: 20px;
        border: 0;
        outline: 0;
        cursor: pointer;
        transition: background 1s;
    }

    .input-group {
        height: 280px;
        display: flex;
        flex-wrap: wrap;
        flex-direction: column;
        gap: 0px 20px;
    }

    .btn-field button.disable {
        background: #eaeaea;
        color: #555;
    }

    #hiddenField1 { display: none; }
    #hiddenField2 { display: none; }
    #hiddenField3 { display: none; }
    #forgotPass { display: block; }
</style>
</head>
<body>

<div class="conntainer">
    <div class="form-box" id="formbox">
        <h1 id="title">Sign In</h1>
        <form action="login.php" method="POST">
            <?php if (!empty($error)) echo $error; ?>
            <div class="input-group">
                <div class="input-field" id="hiddenField1">
                    <input type="text" name="username" placeholder="Name" id="name">
                </div>

                <div class="input-field">
                    <input type="email" name="email" placeholder="Email" required id="email">
                </div>

                <div class="input-field">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="input-field" id="hiddenField2">
                    <input type="text" name="contact_number" placeholder="Contact" id="contactNumber">
                </div>

                <div class="input-field" id="hiddenField3">
                    <input type="text" name="address" placeholder="Address" id="address">
                </div>

            </div>

            <p id="forgotPass">Forgot Password? <a href='#'>Click Here!</a></p>

            <div class="btn-field">
                <button type="submit" id="signInBtn" name="login">Sign In</button>
                <button type="button" id="signUpBtn" class="disable">Sign Up</button>
            </div>

            <a href="./admin/adminLogin.php">Log in as admin</a>
        </form>
    </div>
</div>

<script>
    document.getElementById('contactNumber').addEventListener('input', function (e) 
            {
                const value = e.target.value;
                if (!/^9[78]\d{8}$/.test(value)) 
                {
                    e.target.setCustomValidity('Phone number not in proper format.');
                }
                else 
                {
                    e.target.setCustomValidity('');
                }
            });
    document.getElementById('email').addEventListener('input', function (e) 
            {
                const value = e.target.value;
                if (!/^([a-zA-Z0-9._-]+)@([a-zA-Z0-9.-]+)\.([a-z]{2,20})(\.[a-z]{2,20})?$/.test(value)) 
                {
                    e.target.setCustomValidity('Your email is not in proper format.');
                } 
                else 
                {
                    e.target.setCustomValidity('');
                }
            });

    document.getElementById('name').addEventListener('input', function (e) 
            {
                const value = e.target.value;
                if (!/^[a-z ,.'-]+$/i.test(value)) 
                {
                    e.target.setCustomValidity('Your name is not in proper format.');
                } 
                else 
                {
                    e.target.setCustomValidity('');
                }
            });
    document.getElementById('address').addEventListener('input', function (e) 
            {
                const value = e.target.value;
                if (!/^[a-z ,.'-]+$/i.test(value)) 
                {
                    e.target.setCustomValidity('Your name is not in proper format.');
                } 
                else 
                {
                    e.target.setCustomValidity('');
                }
            });

    let signUpBtn = document.getElementById("signUpBtn");
    let signInBtn = document.getElementById("signInBtn");
    let hiddenField1 = document.getElementById("hiddenField1");
    let hiddenField2 = document.getElementById("hiddenField2");
    let hiddenField3 = document.getElementById("hiddenField3");
    let title = document.getElementById("title");
    let formbox = document.getElementById("formbox");
    let forgotPass = document.getElementById("forgotPass");

    signUpBtn.onclick = function() {
        hiddenField1.style.display = 'block';
        hiddenField2.style.display = 'block';
        hiddenField3.style.display = 'block';
        title.innerHTML = "Sign Up";
        signInBtn.classList.add("disable");
        signUpBtn.classList.remove("disable");
        signUpBtn.type = 'submit';
        signUpBtn.name = 'register';
        formbox.style.maxWidth = 'fit-content';
        forgotPass.style.display = 'none';
    }

    signInBtn.onclick = function() {
        hiddenField1.style.display = 'none';
        hiddenField2.style.display = 'none';
        hiddenField3.style.display = 'none';
        title.innerHTML = "Sign In";
        signUpBtn.classList.add("disable");
        signInBtn.classList.remove("disable");
        signUpBtn.type = 'button';
        formbox.style.maxWidth = '450px';
        forgotPass.style.display = 'block';
    }

    // document.getElementById('contactNumber').addEventListener('input', validatecontactNumber);
</script>


</body>
</html>