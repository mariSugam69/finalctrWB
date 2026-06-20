<?php
session_start();

require "db.php";
require "mailer.php";

$error = "";

/* REGISTER */

if(isset($_POST['register'])){

    $username   = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $email_otp  = trim($_POST['email_otp']);
    $phone_otp  = trim($_POST['phone_otp']);
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm_password'];

    /* VALIDATION */

    if(
        empty($username) ||
        empty($email) ||
        empty($phone) ||
        empty($email_otp) ||
        empty($phone_otp) ||
        empty($password) ||
        empty($confirm)
    ){

        $error = "All fields are required";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $error = "Invalid email format";
    }

    elseif(!preg_match("/^[0-9]{10}$/", $phone)){

        $error = "Phone number must be exactly 10 digits";
    }

    elseif(
        !isset($_SESSION['email_otp']) ||
        !isset($_SESSION['phone_otp'])
    ){

        $error = "Generate OTP first";
    }

    elseif($email_otp != $_SESSION['email_otp']){

        $error = "Invalid Email OTP";
    }

    elseif($phone_otp != $_SESSION['phone_otp']){

        $error = "Invalid Phone OTP";
    }

    elseif(strlen($password) < 6){

        $error = "Password must be at least 6 characters";
    }

    elseif($password != $confirm){

        $error = "Passwords do not match";
    }

    else{

        /* CHECK EXISTING USER */

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email=? OR phone=?"
        );

        $check->bind_param(
            "ss",
            $email,
            $phone
        );

        $check->execute();

        $result = $check->get_result();

        if($result->num_rows > 0){

            $error = "Email or Phone already exists";

        } else {

            /* HASH PASSWORD */

            $hashed = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            /* INSERT USER */

            $stmt = $conn->prepare(
                "INSERT INTO users
                (username,email,phone,password)
                VALUES(?,?,?,?)"
            );

            $stmt->bind_param(
                "ssss",
                $username,
                $email,
                $phone,
                $hashed
            );

           if($stmt->execute()){

    unset($_SESSION['email_otp']);
    unset($_SESSION['phone_otp']);

    $_SESSION['success'] =
    "Registration Successful";

    header("Location: index.php");
    exit();

} else {

    $error = "Registration Failed : " . $conn->error;
}
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.8)),
    url('https://img.freepik.com/premium-photo/realistic-photo-blurred-restaurant-background-with-some-people-eating-chefs-waiters-working-high-resolution-superdetail-16k_967785-42409.jpg');

    background-size:cover;
}

.container{

    width:420px;

    padding:25px;

    border-radius:20px;

    background:rgba(255,255,255,.12);

    backdrop-filter:blur(15px);

    color:white;
}

h2{

    text-align:center;

    margin-bottom:20px;
}

input{

    width:100%;

    padding:12px;

    border:none;

    outline:none;

    border-radius:12px;

    margin:8px 0;

    font-size:14px;
}

.main-btn{

    width:100%;

    padding:12px;

    border:none;

    border-radius:25px;

    background:
    linear-gradient(
        90deg,
        rgba(255,95,109,1),
        rgba(255,195,113,1)
    );

    color:white;

    font-size:15px;

    cursor:pointer;

    margin-top:10px;

    transition:.3s ease;
}

.main-btn:hover{

    transform:translateY(-2px);

    box-shadow:
    0 0 10px rgba(255,255,255,.5),
    0 0 20px rgba(255,255,255,.3);
}

.input-group{

    display:flex;

    gap:8px;

    margin:8px 0;
}

.input-group input{

    flex:1;

    margin:0;
}

.small-btn{

    width:auto;

    padding:10px 14px;

    border:none;

    border-radius:12px;

    cursor:pointer;

    color:white;

    font-size:13px;

    white-space:nowrap;

    background:
    linear-gradient(
        90deg,
        rgba(255,95,109,1),
        rgba(255,195,113,1)
    );

    transition:.3s ease;
}

.small-btn:hover{

    transform:translateY(-2px);
}

.otp-row{

    display:flex;

    justify-content:center;

    margin:10px 0;
}

.otp-box{

    width:130px !important;

    text-align:center;

    font-size:18px;

    font-weight:600;

    letter-spacing:4px;
}

.error-box{

    background:#ff4d4d;

    padding:10px;

    border-radius:10px;

    margin-bottom:15px;

    text-align:center;

    font-size:14px;
}

p{

    text-align:center;

    margin-top:15px;
}

a{

    color:#ffc371;

    text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h2>Create Account</h2>

<?php if($error != ""): ?>

<div class="error-box">
    <?= htmlspecialchars($error) ?>
</div>

<?php endif; ?>

<form method="POST">

<input
type="text"
name="name"
placeholder="Enter Your Name"
value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
required>

<!-- EMAIL -->

<div class="input-group">

<input
type="email"
id="email"
name="email"
placeholder="Email Address"
value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
required>

<button
type="button"
class="small-btn"
onclick="sendEmailOTP()">

Send OTP

</button>

</div>

<div class="otp-row">

<input
type="text"
id="email_otp"
name="email_otp"
class="otp-box"
placeholder="OTP"
maxlength="6"
value="<?= htmlspecialchars($_POST['email_otp'] ?? '') ?>"
required>

</div>

<!-- PHONE -->

<div class="input-group">

<input
type="tel"
id="phone"
name="phone"
placeholder="Phone Number"
maxlength="10"
value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
required>

<button
type="button"
class="small-btn"
onclick="sendPhoneOTP()">

Send OTP

</button>

</div>

<div class="otp-row">

<input
type="text"
id="phone_otp"
name="phone_otp"
class="otp-box"
placeholder="OTP"
maxlength="6"
value="<?= htmlspecialchars($_POST['phone_otp'] ?? '') ?>"
required>

</div>

<!-- PASSWORD -->

<input
type="password"
name="password"
placeholder="Password"
value="<?= htmlspecialchars($_POST['password'] ?? '') ?>"
required>

<input
type="password"
name="confirm_password"
placeholder="Confirm Password"
value="<?= htmlspecialchars($_POST['confirm_password'] ?? '') ?>"
required>

<button
type="submit"
name="register"
class="main-btn">

Register

</button>

</form>
<p>

Already have account?

<a href="login.php">
Login
</a>

</p>

</div>
<script>

function sendEmailOTP(){

    let email =
    document.getElementById("email").value;

    if(email == ""){

        alert("Enter Email Address");
        return;
    }

    let xhr = new XMLHttpRequest();

    xhr.open(
        "POST",
        "send_email_otp.php",
        true
    );

    xhr.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xhr.onload = function(){

        let response =
        this.responseText.trim();

        if(response == "success"){

            alert("Email OTP Sent Successfully");

        } else {

            alert(response);
        }
    };

    xhr.send(
        "email=" + encodeURIComponent(email)
    );
}

/* PHONE OTP */

function sendPhoneOTP(){

    let phone =
    document.getElementById("phone").value;

    if(phone == ""){

        alert("Enter Phone Number");
        return;
    }

    if(phone.length != 10){

        alert("Phone number must be 10 digits");
        return;
    }

    let xhr = new XMLHttpRequest();

    xhr.open(
        "POST",
        "send_phone_otp.php",
        true
    );

    xhr.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xhr.onload = function(){

        let response = this.responseText.trim();

        if(response.startsWith("https://wa.me")){

            window.open(response,'_blank');

        } else {

            alert(response);
        }
    };

    xhr.send(
        "phone=" + encodeURIComponent(phone)
    );
}

</script>
</body>
</html>