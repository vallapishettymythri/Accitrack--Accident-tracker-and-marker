<?php 
include('sidebar.php'); 
session_start();
include('./conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Road Accident Map Marker</title>

    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
        * { margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body {
            background-image: linear-gradient(to right, #243949 0%, #517fa4 100%);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }
        .main { display: flex; justify-content: center; padding: 30px 0; min-height: 100vh; align-items: flex-start; }
        .container {
            display: flex; justify-content: flex-start; gap: 20px;
            padding: 20px; width: 1000px; height: 540px; border-radius: 10px;
            background-color: #fff; box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
            position: relative; /* Important for positioning the pin */
        }
        .map-container { width: 55%; height: 100%; }
        .map { width: 100%; height: 100%; }
        .marker-container { width: 47%; height: 100%; display: flex; flex-direction: column; justify-content: space-between; }
        .marker-container > h1, .marked > h2 { font-size: 20px; margin: 5px 0; }
        .marker { height: auto; overflow: visible; margin-bottom: 10px; }
        .input-group { display: flex; align-items: center; justify-content: space-between; width: 95%; margin: 10px; }
        .input-group > input { padding: 5px; outline: none; font-size: 15px; width: 220px; }
        .marker > button {
            width: 95%; padding: 5px; font-size: 17px; margin: 10px; cursor: pointer;
            border-radius: 5px; border: none;
            box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px; background-color: #fff;
        }
        .marker > button:hover { background-color: rgb(220, 220, 220); }
        .marked { flex-grow: 1; overflow-y: auto; padding: 5px 0; }
        #markedLocations { height: 100%; overflow-y: auto; font-size: 13px; list-style: none; padding: 0 5px; margin: 0; }
        #markedLocations > li { display: flex; justify-content: center; align-items: center; }
        #markedLocations > li div {
            display: flex; justify-content: space-between; background-color: rgba(255, 255, 255, 0.5);
            width: 90%; margin: 10px;
        }
        #markedLocations > li div button {
            font-size: 16px; color: rgb(0, 0, 255); text-decoration: underline;
            background-color: transparent; border: none; cursor: pointer;
        }
        #markedLocations > li div button:hover { color: rgb(88, 88, 255); text-decoration: none; }
        #markedLocations > li > button {
            background-color: transparent; border: none; outline: none;
            font-size: 17px; margin-left: 10px; color: rgb(220, 20, 20);
            cursor: pointer; width: 20px;
        }
        #markedLocations > li > button:hover { background-color: rgb(220, 200, 200); color: rgb(240, 10, 10); }

        /* Live Location Pin Beside the Form */
        #liveLocationBtn {
            position: absolute;
            top: 10%;
            right: -45px; /* distance outside the form */
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 35px;
            line-height: 1;
            color: red;
            z-index: 1000;
            transition: transform 0.2s;
        }
        #liveLocationBtn:hover { transform: translateY(-50%) scale(1.1); }
    </style>
</head>
<body>

<div class="main">
    <div class="container">
        <!-- Live Location Button (Attached to Form) -->
        <button id="liveLocationBtn" title="Share Live Location">📍</button>

        <div class="marker-container">  
            <h1>Road Accident Marker Area</h1>
            <hr>
            <form class="marker" action="./endpoint/add-mark.php" method="POST">
                <div class="input-group">
                    <h3>Date of Accident:</h3>
                    <input id="date" type="date" name="date" required>
                </div>
                <div class="input-group">
                    <h3>Vehicle/s Involve:</h3>
                    <input id="markerName" type="text" name="mark_name" required>
                </div>
                <div class="input-group">
                    <h3>Details:</h3>
                    <input id="details" type="text" name="details" required>
                </div>
                <div class="input-group">
                    <h3>Latitude:</h3>
                    <!-- removed readonly -->
                    <input id="latitude" type="text" name="mark_lat" required>
                </div>
                <div class="input-group">
                    <h3>Longitude:</h3>
                    <!-- removed readonly -->
                    <input id="longitude" type="text" name="mark_long" required>
                </div>
                <button type="submit" id="saveMarker">Save Marker</button>
            </form>

            <hr>
            <div class="marked">
                <h2>Road Accident Marked Locations</h2>
                <ul id="markedLocations">
                    <?php 
                        $stmt = $conn->prepare("SELECT * FROM tbl_mark");
                        $stmt->execute();
                        $result = $stmt->fetchAll();
                        foreach($result as $row) {
                            $markId = $row['tbl_mark_id'];
                            $date = $row['date'];
                            $markName = $row['mark_name'];
                            $markDetails = $row['details'];
                            $markLat = $row['mark_lat'];
                            $markLong = $row['mark_long'];
                            ?>
                            <li id="<?= $markId ?>">
                                <div>
                                    <b><?= $date ?></b> <?= $markName ?>
                                    <button onclick="viewLocation('<?= $markName ?>', '<?= $markDetails ?>', <?= $markLat ?>, <?= $markLong ?>)">View Location</button>
                                </div>
                                <button onclick="deleteMark(<?= $markId ?>)">x</button>
                            </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="map-container">
            <div class="map" id="map"></div>
        </div>
    </div>
</div>

<!-- Leaflet.js JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([17.385044, 78.486671], 11);

    L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {    
        attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var markers = [];
    var liveMarker = null;

    // Load all stored markers
    <?php foreach($result as $row): ?>
        updateMarkedLocations('<?= $row['date'] ?>', '<?= $row['mark_name'] ?>', '<?= $row['details'] ?>', <?= $row['mark_lat'] ?>, <?= $row['mark_long'] ?>);
    <?php endforeach; ?>

    // Click on map → update inputs
    map.on('click', function(e) {
        document.getElementById('latitude').value = e.latlng.lat.toFixed(6);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(6);
    });

    function updateMarkedLocations(date, name, details, lat, long) {
        var marker = L.marker([lat, long]).addTo(map);
        marker.bindPopup("<b>Date:</b> " + date + "<br><b>Vehicle/s:</b> " + name + "<br><b>Details:</b> " + details);
        markers.push(marker);
    }

    function viewLocation(name, details, lat, lng) {
        var marker = L.marker([lat, lng]).addTo(map);
        marker.bindPopup("<b>Vehicle/s:</b> " + name + "<br><b>Details:</b> " + details).openPopup();
        map.panTo(new L.LatLng(lat, lng));
    }

    function deleteMark(id) {
        if (confirm("Do you want to delete this mark?")) {
            window.location = "./endpoint/delete-mark.php?mark=" + id;
        }
    }

    // Live Location Button
    document.getElementById('liveLocationBtn').addEventListener('click', function() {
        if (confirm("Do you want to share your live location?")) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;

                    if (liveMarker) { map.removeLayer(liveMarker); }
                    liveMarker = L.marker([lat, lng], {
                        icon: L.icon({
                            iconUrl: 'https://cdn-icons-png.flaticon.com/512/1483/1483336.png',
                            iconSize: [30, 30],
                            iconAnchor: [15, 30],
                            popupAnchor: [0, -25]
                        })
                    }).addTo(map);
                    liveMarker.bindPopup("📍 You are here").openPopup();
                    map.setView([lat, lng], 14);
                });
            } else {
                alert("Geolocation is not supported by your browser.");
            }
        }
    });

    // NEW: Manual lat/lng input → update map
    document.getElementById('latitude').addEventListener('change', updateMapFromInputs);
    document.getElementById('longitude').addEventListener('change', updateMapFromInputs);

    function updateMapFromInputs() {
        var lat = parseFloat(document.getElementById('latitude').value);
        var lng = parseFloat(document.getElementById('longitude').value);

        if (!isNaN(lat) && !isNaN(lng)) {
            if (liveMarker) { map.removeLayer(liveMarker); }
            liveMarker = L.marker([lat, lng]).addTo(map);
            liveMarker.bindPopup("📍 Custom Location").openPopup();
            map.setView([lat, lng], 14);
        }
    }
</script>
</body>
</html>
