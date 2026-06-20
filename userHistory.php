<?php
session_start();
require "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    die("User ID missing");
}

$userId = intval($_GET['id']);

/* USER DETAILS */

$userQuery = $conn->query("
    SELECT *
    FROM users
    WHERE id='$userId'
");

$user = $userQuery->fetch_assoc();

if(!$user){
    die("User not found");
}

/* BOOKED EVENTS */

$bookedEvents = $conn->query("
    SELECT *
    FROM bookings
    WHERE user_id='$userId'
    ORDER BY id DESC
");

/* ADDED EVENTS */

$addedEvents = $conn->query("
    SELECT *
    FROM events
    WHERE caterer_id='$userId'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User History</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins",sans-serif;
}

body{

    min-height:100vh;

    background:
    linear-gradient(rgba(0,0,0,.85), rgba(0,0,0,.92)),
    url("https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=1600")
    no-repeat center center fixed;

    background-size:cover;

    padding:30px;
}

.container{

    max-width:1200px;

    margin:auto;
}

/* CARD */

.card{

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(18px);

    border-radius:25px;

    padding:30px;

    margin-bottom:30px;

    box-shadow:0 10px 35px rgba(0,0,0,.5);
}

.title{

    color:white;

    font-size:28px;

    margin-bottom:25px;
}

.user-box{

    display:flex;

    align-items:center;

    gap:25px;
}

.user-box img{

    width:120px;
    height:120px;

    border-radius:50%;

    object-fit:cover;

    border:4px solid white;
}

.user-info{

    color:white;

    line-height:2;
}

/* TABLE */

table{

    width:100%;

    border-collapse:collapse;

    overflow:hidden;

    border-radius:15px;
}

table th{

    background:rgba(255,255,255,.15);

    color:white;

    padding:16px;

    text-align:center;
}

table td{

    padding:16px;

    color:#f3f4f6;

    text-align:center;

    border-bottom:1px solid rgba(255,255,255,.08);
}

table tr:hover{

    background:rgba(255,255,255,.05);
}

/* NO DATA */

.no-data{

    color:#ddd;

    text-align:center;

    padding:20px;
}

/* BACK BUTTON */

.back-btn{

    display:inline-block;

    margin-top:10px;

    padding:13px 35px;

    border-radius:35px;

    text-decoration:none;

    background:
    linear-gradient(
    90deg,
    #ff5f6d,
    #ffc371
    );

    color:white;

    font-weight:600;

    transition:.3s ease;
}

.back-btn:hover{

    color:black;

    transform:translateY(-3px);

    box-shadow:
    0 0 12px rgba(255,255,255,.8),
    0 0 25px rgba(255,255,255,.5);
}

</style>

</head>

<body>

<div class="container">

    <!-- USER DETAILS -->

    <div class="card">

        <div class="title">
            👤 User Details
        </div>

        <div class="user-box">

            <?php if(!empty($user['profile_pic'])): ?>

                <img src="uploads/<?= htmlspecialchars($user['profile_pic']) ?>">

            <?php else: ?>

                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">

            <?php endif; ?>

            <div class="user-info">

                <h2><?= htmlspecialchars($user['username']) ?></h2>

                <p>Email: <?= htmlspecialchars($user['email']) ?></p>

                <p>Phone: <?= htmlspecialchars($user['phone']) ?></p>

            </div>

        </div>

    </div>

    <!-- BOOKED EVENTS -->

    <div class="card">

        <div class="title">
            🎟 Booked Events History
        </div>

        <table>

            <tr>

                <th>ID</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>

            </tr>

            <?php if($bookedEvents && $bookedEvents->num_rows > 0): ?>

                <?php while($book = $bookedEvents->fetch_assoc()): ?>

                <tr>

                    <td>#<?= $book['id'] ?></td>

                    <td><?= htmlspecialchars($book['event_name']) ?></td>

                    <td><?= htmlspecialchars($book['event_date']) ?></td>

                    <td><?= htmlspecialchars($book['location']) ?></td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="4" class="no-data">

                        No booked events found

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

    <!-- ADDED EVENTS -->

    <div class="card">

        <div class="title">
            🎉 Added Events History
        </div>

        <table>

            <tr>

                <th>ID</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Workers</th>

            </tr>

            <?php if($addedEvents && $addedEvents->num_rows > 0): ?>

                <?php while($event = $addedEvents->fetch_assoc()): ?>

                <tr>

                    <td>#<?= $event['id'] ?></td>

                    <td><?= htmlspecialchars($event['event_name']) ?></td>

                    <td><?= htmlspecialchars($event['date']) ?></td>

                    <td><?= htmlspecialchars($event['time']) ?></td>

                    <td><?= htmlspecialchars($event['location']) ?></td>

                    <td><?= htmlspecialchars($event['workers_needed']) ?></td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="6" class="no-data">

                        No added events found

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

    <center>

        <a href="admin.php" class="back-btn">

            ⬅ Back 

        </a>

    </center>

</div>

</body>
</html>