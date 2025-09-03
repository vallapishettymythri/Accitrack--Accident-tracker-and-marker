<?php 
include('sidebar.php'); 
session_start();
include('./conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch pins from tbl_user_marks JOIN tbl_mark
$stmt = $conn->prepare("
    SELECT m.tbl_mark_id, m.date, m.mark_name, m.details, m.mark_lat, m.mark_long
    FROM tbl_user_marks um
    JOIN tbl_mark m ON um.mark_id = m.tbl_mark_id
    WHERE um.user_id = :user_id
    ORDER BY m.date DESC
");
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$pins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AcciTrack+ | My Pins</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
        * { margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }

        body {
            background-image: linear-gradient(to right, #243949 0%, #517fa4 100%);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        .main {
            display: flex;
            justify-content: center;
            padding: 30px 0;
            min-height: 100vh;
            align-items: flex-start;
        }

        .container-box {
            display: flex;
            flex-direction: column;
            padding: 20px;
            width: 1000px;
            min-height: 540px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
            position: relative;
        }

        .container-box h1 {
            font-size: 22px;
            margin-bottom: 15px;
        }

        /* Road Accident Marked Locations */
        .marked { flex-grow: 1; overflow-y: auto; padding: 5px 0; }
        #markedLocations { list-style: none; padding: 0; margin: 0; }
        #markedLocations li { display: flex; justify-content: center; align-items: center; }
        #markedLocations li div {
            display: flex; justify-content: space-between;
            background-color: rgba(255,255,255,0.5);
            width: 90%; margin: 10px; padding: 5px 10px;
        }
        #markedLocations li div button {
            font-size: 16px; color: blue; text-decoration: underline;
            background-color: transparent; border: none; cursor: pointer;
        }
        #markedLocations li div button:hover { color: darkblue; text-decoration: none; }
        #markedLocations li > button {
            background-color: transparent; border: none; outline: none;
            font-size: 17px; margin-left: 10px; color: red; cursor: pointer;
        }
        #markedLocations li > button:hover { background-color: #f8d7da; color: darkred; }
    </style>
</head>
<body>

<div class="main">
    <div class="container-box">

        <h1>My Pins</h1>
        <hr>
        <div class="marked">
            <h2>Road Accident Marked Locations</h2>
            <ul id="markedLocations">
                <?php if (empty($pins)) { ?>
                    <li><div><b>No Pins Saved Yet</b></div></li>
                <?php } else { 
                    foreach($pins as $row) { 
                        $markId = $row['tbl_mark_id'];
                        $date = htmlspecialchars($row['date']);
                        $markName = htmlspecialchars($row['mark_name']);
                        $markDetails = htmlspecialchars($row['details']);
                        $markLat = $row['mark_lat'];
                        $markLong = $row['mark_long'];
                ?>
                    <li id="pin<?= $markId ?>">
                        <div>
                            <b><?= $date ?></b> <?= $markName ?>
                            <button onclick="viewLocation('<?= $markName ?>','<?= $markDetails ?>',<?= $markLat ?>,<?= $markLong ?>)">
                                View Location
                            </button>
                        </div>
                        <button onclick="deletePin(<?= $markId ?>)">x</button>
                    </li>
                <?php } } ?>
            </ul>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
function viewLocation(name, details, lat, lng) {
    alert("📍 " + name + "\n" + details + "\nLat: " + lat + ", Lng: " + lng);
}

function deletePin(id){
    if(confirm("Are you sure you want to delete this pin?")){
        $.post("delete_pin.php", { id: id }, function(){
            $("#pin"+id).remove();
        });
    }
}
</script>

</body>
</html>
