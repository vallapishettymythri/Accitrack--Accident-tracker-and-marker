<?php 
include('sidebar.php'); 
session_start();
include('./conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AcciTrack+ | SOS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    width: 600px;
    min-height: 300px;
    border-radius: 10px;
    background-color: #fff;
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    text-align: center;
}

.sos-btn {
    background-color: red;
    color: white;
    font-size: 50px;
    border: none;
    border-radius: 50%;
    width: 150px;
    height: 150px;
    margin: 30px auto;
    box-shadow: 0 0 20px rgba(255,0,0,0.7);
    transition: 0.3s;
}

.sos-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 30px rgba(255,0,0,1);
}

#countdown {
    font-size: 20px;
    color: red;
    margin-top: 10px;
    display: none;
}
</style>
</head>
<body>

<div class="main">
    <div class="container-box">
        <h1>Emergency SOS</h1>
        <p>Press the button to send an SOS alert with your live location.</p>

        <button class="sos-btn" id="sosBtn"><i class="fa fa-bell"></i></button>
        <div id="countdown"></div>
        <button class="btn btn-secondary mt-3" id="cancelBtn" style="display:none;">Cancel SOS</button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
let countdownTimer;
let secondsLeft = 5;
let sosTriggered = false;

$("#sosBtn").click(function(){
    if(sosTriggered) return;
    sosTriggered = true;
    secondsLeft = 5;
    $("#countdown").text("Sending SOS in " + secondsLeft + " seconds...").show();
    $("#cancelBtn").show();

    countdownTimer = setInterval(() => {
        secondsLeft--;
        if(secondsLeft > 0) {
            $("#countdown").text("Sending SOS in " + secondsLeft + " seconds...");
        } else {
            clearInterval(countdownTimer);
            sendSOS();
        }
    }, 1000);
});

$("#cancelBtn").click(function(){
    clearInterval(countdownTimer);
    $("#countdown").text("SOS Cancelled").css("color","green");
    $(this).hide();
    sosTriggered = false;

    // Optional: save cancel to DB
    $.post("save_sos.php", {cancel:true});
    setTimeout(()=>{ $("#countdown").fadeOut(); },2000);
});

function sendSOS(){
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(function(pos){
            let lat = pos.coords.latitude;
            let lng = pos.coords.longitude;

            // Send email with live location
            $.post("send_sos_email.php", {lat:lat, lng:lng}, function(resp){
                $("#countdown").text(resp).css("color","red");
                $("#cancelBtn").hide();
            });
        }, function(){
            $("#countdown").text("Failed to get location").css("color","orange");
        });
    } else {
        alert("Geolocation not supported.");
    }
}
</script>
</body>
</html>
