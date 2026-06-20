<?php
session_start();
include "db.php";

/* LOGIN CHECK */

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* CHECK EVENT ID */

if(!isset($_GET['id'])){

    die("Invalid Event ID");
}

$event_id = intval($_GET['id']);

$message = "";

/* FETCH EVENT */

$stmt = $conn->prepare("
    SELECT *
    FROM events
    WHERE id = ?
");

$stmt->bind_param("i", $event_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){

    die("Event Not Found");
}

$event = $result->fetch_assoc();

/* AUTO CREATE rem_workers */

if(
    !isset($event['rem_workers']) ||
    $event['rem_workers'] == NULL
){

    $setWorkers = $conn->prepare("
        UPDATE events
        SET rem_workers = workers_needed
        WHERE id = ?
    ");

    $setWorkers->bind_param(
        "i",
        $event_id
    );

    $setWorkers->execute();

    $event['rem_workers'] =
    $event['workers_needed'];
}

/* CONFIRM EVENT */

if(isset($_POST['join_event'])){

    /* CHECK ALREADY BOOKED */

    $checkBooking = $conn->prepare("
        SELECT id
        FROM bookings
        WHERE user_id = ?
        AND event_id = ?
    ");

    $checkBooking->bind_param(
        "ii",
        $user_id,
        $event_id
    );

    $checkBooking->execute();

    $bookingResult =
    $checkBooking->get_result();

    /* ONE USER CAN BOOK ONLY ONE TIME */

    if($bookingResult->num_rows > 0){

        $message =
        "⚠ You Already Booked This Event";

    }else{

        /* CHECK REMAINING WORKERS */

        $checkWorkers = $conn->prepare("
            SELECT rem_workers
            FROM events
            WHERE id = ?
        ");

        $checkWorkers->bind_param(
            "i",
            $event_id
        );

        $checkWorkers->execute();

        $workerData =
        $checkWorkers
        ->get_result()
        ->fetch_assoc();

        if($workerData['rem_workers'] > 0){

            /* INSERT BOOKING */

            $insert = $conn->prepare("
                INSERT INTO bookings
                (
                    user_id,
                    event_id
                )
                VALUES (?,?)
            ");

            $insert->bind_param(
                "ii",
                $user_id,
                $event_id
            );

            if($insert->execute()){

                /* UPDATE rem_workers */

                $update = $conn->prepare("
                    UPDATE events
                    SET rem_workers =
                    rem_workers - 1
                    WHERE id = ?
                    AND rem_workers > 0
                ");

                $update->bind_param(
                    "i",
                    $event_id
                );

                $update->execute();

                /* BOOKING ID */

                $booking_id =
                $insert->insert_id;

                /* REDIRECT PAYMENT */

               /* REDIRECT TO PAYMENT PAGE */

/* BOOKING ID */

$booking_id = $insert->insert_id;

/* REDIRECT TO PAYMENT PAGE */

header(
    "Location: payment.php?booking_id=" .
    $booking_id .
    "&event_id=" .
    $event_id
);

exit();

            }else{

                $message =
                "❌ Booking Failed";
            }

        }else{

            $message =
            "❌ Workers Full";
        }
    }
}

/* REFRESH EVENT */

$refresh = $conn->prepare("
    SELECT *
    FROM events
    WHERE id = ?
");

$refresh->bind_param(
    "i",
    $event_id
);

$refresh->execute();

$event = $refresh
->get_result()
->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Join Event</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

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

    padding:30px;

    background:
    linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.85)),
    url("https://img.freepik.com/premium-photo/realistic-photo-blurred-restaurant-background-with-some-people-eating-chefs-waiters-working-high-resolution-superdetail-16k_967785-42409.jpg")
    no-repeat center center/cover;
}

.container{

    width:700px;

    padding:35px;

    border-radius:30px;

    background:rgba(255,255,255,.12);

    backdrop-filter:blur(18px);

    box-shadow:0 10px 40px rgba(0,0,0,.6);

    color:white;
}

.title{

    text-align:center;

    font-size:32px;

    margin-bottom:25px;
}

.card{

    background:#f2f2f2;

    color:#333;

    padding:25px;

    border-radius:20px;

    box-shadow:0 5px 15px rgba(0,0,0,.3);
}

.info{

    margin:12px 0;

    font-size:17px;
}

.info b{

    color:#ff5f6d;
}

.message{

    text-align:center;

    margin-bottom:20px;

    font-size:18px;

    font-weight:600;

    color:yellow;
}

.join-btn{

    width:100%;

    margin-top:25px;

    padding:14px;

    border:none;

    border-radius:30px;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    color:white;

    background:
    linear-gradient(90deg,#ff5f6d,#ffc371);

    transition:.3s ease;
}

.join-btn:hover{

    color:black;

    transform:translateY(-3px);

    box-shadow:
    0 0 10px rgba(255,255,255,.8),
    0 0 20px rgba(255,255,255,.5);
}

.full-btn{

    width:100%;

    margin-top:25px;

    padding:14px;

    border:none;

    border-radius:30px;

    font-size:16px;

    font-weight:600;

    color:white;

    background:red;

    cursor:not-allowed;
}

.back-btn{

    display:block;

    text-align:center;

    margin-top:20px;

    padding:12px;

    border-radius:30px;

    text-decoration:none;

    color:white;

    background:
    linear-gradient(90deg,#4facfe,#00f2fe);

    transition:.3s;
}

.back-btn:hover{

    color:black;

    transform:translateY(-2px);
}

</style>

</head>

<body>

<div class="container">

<div class="title">
🎉 Join Event
</div>

<?php if($message != ""): ?>

<div class="message">
<?= $message ?>
</div>

<?php endif; ?>

<div class="card">

<div class="info">
<b>🎉 Event:</b>
<?= htmlspecialchars($event['event_name']) ?>
</div>

<div class="info">
<b>📍 Location:</b>
<?= htmlspecialchars($event['location']) ?>
</div>

<div class="info">
<b>📅 Date:</b>
<?= htmlspecialchars($event['date']) ?>
</div>

<div class="info">
<b>⏰ Time:</b>
<?= htmlspecialchars($event['time']) ?>
</div>

<div class="info">

<b>👷 Workers Needed:</b>
<?= htmlspecialchars($event['workers_needed']) ?>

<br><br>

<b>✅ Remaining Workers:</b>
<?= htmlspecialchars($event['rem_workers']) ?>

</div>

<div class="info">
<b>👨‍🍳 Caterer:</b>
<?= htmlspecialchars($event['caterer_name']) ?>
</div>

<div class="info">
<b>📞 Contact:</b>
<?= htmlspecialchars($event['caterer_contact']) ?>
</div>

<form method="POST">

<?php if($event['rem_workers'] > 0): ?>

<button
type="submit"
name="join_event"
class="join-btn">

✅ Confirm

</button>

<?php else: ?>

<button
type="button"
class="full-btn">

❌ Full

</button>

<?php endif; ?>

</form>

<a href="viewEvents.php" class="back-btn">

← Back

</a>

</div>

</div>

</body>
</html>