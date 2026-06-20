<?php
session_start();
require "db.php";

/* LOGIN CHECK */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH USER BOOKING HISTORY */

$stmt = $conn->prepare("
    SELECT *
    FROM bookings
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

$history = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My History | Catering Connect</title>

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

    padding:20px;

    background:
    linear-gradient(rgba(0,0,0,.75),rgba(0,0,0,.88)),
    url("https://img.freepik.com/premium-photo/realistic-photo-blurred-restaurant-background-with-some-people-eating-chefs-waiters-working-high-resolution-superdetail-16k_967785-42409.jpg")
    no-repeat center center fixed;

    background-size:cover;
}

.container{

    width:100%;
    max-width:750px;

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(15px);

    border-radius:25px;

    padding:30px;

    box-shadow:0 15px 35px rgba(0,0,0,.5);

    color:white;
}

h2{

    text-align:center;

    margin-bottom:25px;

    font-size:32px;
}

.card{

    background:rgba(255,255,255,.08);

    padding:20px;

    margin-bottom:18px;

    border-radius:18px;

    transition:.3s ease;
}

.card:hover{

    transform:translateY(-4px);

    box-shadow:
    0 0 12px rgba(255,255,255,.2);
}

.card h3{

    margin-bottom:12px;

    color:#ffc371;
}

.card p{

    margin:8px 0;

    color:#f3f4f6;

    font-size:15px;
}

.amount{

    margin-top:10px;

    color:#22c55e;

    font-weight:700;

    font-size:18px;
}

.backBtn{

    display:block;

    text-align:center;

    margin-top:25px;

    padding:14px;

    border-radius:30px;

    text-decoration:none;

    color:white;

    font-weight:600;

    background:
    linear-gradient(
    90deg,
    #ff5f6d,
    #ffc371
    );

    transition:.3s ease;
}

.backBtn:hover{

    color:black;

    transform:translateY(-3px);

    box-shadow:
    0 0 10px rgba(255,255,255,.7),
    0 0 20px rgba(255,255,255,.4);
}

.empty{

    text-align:center;

    color:#ccc;

    margin-top:20px;

    font-size:18px;
}

</style>

</head>

<body>

<div class="container">

    <h2>📜 My Booking History</h2>

    <?php if(count($history) > 0): ?>

        <?php foreach($history as $event): ?>

            <div class="card">

                <h3>
                    🎉 <?= htmlspecialchars($event['event_name']) ?>
                </h3>

                <p>
                    📍 Location :
                    <?= htmlspecialchars($event['location']) ?>
                </p>

                <p>
                    📅 Date :
                    <?= htmlspecialchars($event['event_date']) ?>
                </p>

               

                <p class="amount">
                    💰 Paid :
                    ₹<?= htmlspecialchars($event['amount']) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p class="empty">
            No booking history found
        </p>

    <?php endif; ?>

    <a href="viewEvents.php" class="backBtn">
        ⬅ Back
    </a>

</div>

</body>
</html>