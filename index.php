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
    <!-- Leaflet Routing Machine CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    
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
            position: relative;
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

        #liveLocationBtn, #stopLiveBtn {
            position: absolute;
            top: 10%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 35px;
            line-height: 1;
            z-index: 1000;
            transition: transform 0.2s;
        }
        #liveLocationBtn { right: -45px; color: red; }
        #stopLiveBtn { right: -90px; color: darkred; }
        #liveLocationBtn:hover, #stopLiveBtn:hover { transform: translateY(-50%) scale(1.1); }

        .legend {
            background: white;
            padding: 8px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.4);
            font-size: 13px;
            line-height: 18px;
        }
        .legend h4 {
            margin: 0 0 5px 0;
            font-size: 14px;
            font-weight: bold;
        }

        /* Mobile Phones */
@media (max-width: 600px) {
    .container {
        flex-direction: column;   /* Stack map and marker panel */
        width: 95%;
        height: auto;             /* Allow height to adjust */
    }

    .marker-container, .map-container {
        width: 100%;
        min-height: 300px;        /* Ensures map is visible */
    }

    .map {
        height: 300px;            /* Map height for mobile */
    }

    #liveLocationBtn {
        right: 10px;              /* Adjust button position for mobile */
        top: 5%;
    }

    #stopLiveBtn {
        right: 60px;              /* Adjust button position for mobile */
        top: 5%;
    }
}

    </style>
</head>
<body>

<div class="main">
    <div class="container">
        <button id="liveLocationBtn" title="Share Live Location">📍</button>
        <button id="stopLiveBtn" title="Stop Live Location">🛑</button>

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
                    <input id="latitude" type="text" name="mark_lat" required>
                </div>
                <div class="input-group">
                    <h3>Longitude:</h3>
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

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

<script>
var map = L.map('map').setView([17.385044, 78.486671], 11);

L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {    
    attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var markers = [];
var liveMarker = null;
var routeControl = null;
var liveWatchId = null;

var accidentIcon = L.icon({
    iconUrl: 'https://unpkg.com/leaflet@1.9.3/dist/images/marker-icon.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.3/dist/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
});

var hospitalIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.3/dist/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
});

<?php foreach($result as $row): ?>
    updateMarkedLocations('<?= $row['date'] ?>', '<?= $row['mark_name'] ?>', '<?= $row['details'] ?>', <?= $row['mark_lat'] ?>, <?= $row['mark_long'] ?>);
<?php endforeach; ?>

map.on('click', function(e) {
    document.getElementById('latitude').value = e.latlng.lat.toFixed(6);
    document.getElementById('longitude').value = e.latlng.lng.toFixed(6);
});

function updateMarkedLocations(date, name, details, lat, long) {
    var marker = L.marker([lat, long], {icon: accidentIcon}).addTo(map);
    marker.bindPopup("<b>Date:</b> " + date + "<br><b>Vehicle/s:</b> " + name + "<br><b>Details:</b> " + details);
    markers.push(marker);
}

function viewLocation(name, details, lat, lng) {
    var marker = L.marker([lat, lng], {icon: accidentIcon}).addTo(map);
    marker.bindPopup("<b>Vehicle/s:</b> " + name + "<br><b>Details:</b> " + details).openPopup();
    map.panTo(new L.LatLng(lat, lng));
}

function deleteMark(id) {
    if (confirm("Do you want to delete this mark?")) {
        window.location = "./endpoint/delete-mark.php?mark=" + id;
    }
}

// ================== HOSPITAL MARKERS ==================
var hospitalsArray = [];
<?php
if (($handle = fopen("hospitals.csv", "r")) !== FALSE) {
    $header = fgetcsv($handle);
    while (($data = fgetcsv($handle)) !== FALSE) {
        $name = addslashes($data[0]);
        $type = addslashes($data[1]);
        $specialty = addslashes($data[2]);
        $location = addslashes($data[3]);
        $beds = addslashes($data[4]);
        $contact = addslashes($data[5]);
        $lat = isset($data[7]) ? $data[7] : "";
        $lng = isset($data[8]) ? $data[8] : "";
        if ($lat && $lng) {
            echo "hospitalsArray.push({name:'$name', type:'$type', specialty:'$specialty', location:'$location', beds:'$beds', contact:'$contact', lat:$lat, lng:$lng});\n";
        }
    }
    fclose($handle);
}
?>

// Add hospital markers on map
hospitalsArray.forEach(function(hospital) {
    var marker = L.marker([hospital.lat, hospital.lng], {icon: hospitalIcon}).addTo(map);
    marker.bindPopup("<b>"+hospital.name+"</b><br>Type: "+hospital.type+"<br>Specialty: "+hospital.specialty+"<br>Location: "+hospital.location+"<br>Beds: "+hospital.beds+"<br><a href='tel:"+hospital.contact+"'><button>📞 Call</button></a>");

    marker.on('click', function() {
        if (!liveMarker) { alert("Please click on the live location first!"); return; }

        marker.openPopup();

        if (routeControl) map.removeControl(routeControl);

        routeControl = L.Routing.control({
            waypoints: [
                L.latLng(liveMarker.getLatLng().lat, liveMarker.getLatLng().lng),
                L.latLng(hospital.lat, hospital.lng)
            ],
            routeWhileDragging: false,
            draggableWaypoints: false,
            addWaypoints: false,
            createMarker: function() { return null; }
        }).addTo(map);
    });
});

// ================== LIVE LOCATION + NEARBY HOSPITALS ==================
function getDistance(lat1, lng1, lat2, lng2) {
    var R = 6371; 
    var dLat = (lat2-lat1) * Math.PI / 180;
    var dLng = (lng2-lng1) * Math.PI / 180;
    var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI/180) * Math.cos(lat2 * Math.PI/180) *
            Math.sin(dLng/2) * Math.sin(dLng/2);
    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

function showNearestHospitals(lat, lng) {
    if (!hospitalsArray.length) return;
    var distances = hospitalsArray.map(function(hospital){
        return {
            hospital: hospital,
            dist: getDistance(lat, lng, hospital.lat, hospital.lng)
        };
    });
    distances.sort(function(a,b){ return a.dist - b.dist; });
    var nearest = distances.slice(0,3); 

    var content = "<b>Nearest Hospitals:</b><br>";
    nearest.forEach(function(n){
        content += n.hospital.name + " (" + n.dist.toFixed(2) + " km) <button onclick='routeToHospital("+n.hospital.lat+","+n.hospital.lng+")'>Route Here</button><br>";
    });

    liveMarker.bindPopup(content).openPopup();
}

function routeToHospital(lat, lng) {
    if (routeControl) map.removeControl(routeControl);
    routeControl = L.Routing.control({
        waypoints: [
            L.latLng(liveMarker.getLatLng().lat, liveMarker.getLatLng().lng),
            L.latLng(lat, lng)
        ],
        routeWhileDragging: false,
        draggableWaypoints: false,
        addWaypoints: false,
        createMarker: function() { return null; }
    }).addTo(map);
}

// ================== LIVE LOCATION ==================
document.getElementById('liveLocationBtn').addEventListener('click', function() {
    if (confirm("Do you want to share your live location?")) {
        if (navigator.geolocation) {
            if (liveWatchId) navigator.geolocation.clearWatch(liveWatchId);

            liveWatchId = navigator.geolocation.watchPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;

                if (liveMarker) map.removeLayer(liveMarker);

                liveMarker = L.marker([lat, lng], {
                    icon: L.icon({
                        iconUrl: 'https://cdn-icons-png.flaticon.com/512/1483/1483336.png',
                        iconSize: [30,30],
                        iconAnchor: [15,30],
                        popupAnchor: [0,-25]
                    })
                }).addTo(map);

                liveMarker.bindPopup("📍 You are here").openPopup();
                map.setView([lat, lng], 14);

                // Show nearest hospitals automatically
                showNearestHospitals(lat, lng);

            }, function(error) {
                alert("Error getting location: " + error.message);
            }, { enableHighAccuracy: true, maximumAge: 0, timeout: 10000 });
        } else {
            alert("Geolocation is not supported by your browser.");
        }
    }
});

document.getElementById('stopLiveBtn').addEventListener('click', function() {
    if (liveMarker) { map.removeLayer(liveMarker); liveMarker = null; }
    if (routeControl) { map.removeControl(routeControl); routeControl = null; }
    if (liveWatchId) { navigator.geolocation.clearWatch(liveWatchId); liveWatchId = null; }
});

document.getElementById('latitude').addEventListener('change', updateMapFromInputs);
document.getElementById('longitude').addEventListener('change', updateMapFromInputs);

function updateMapFromInputs() {
    var lat = parseFloat(document.getElementById('latitude').value);
    var lng = parseFloat(document.getElementById('longitude').value);
    if (!isNaN(lat) && !isNaN(lng)) {
        if (liveMarker) map.removeLayer(liveMarker);
        liveMarker = L.marker([lat, lng]).addTo(map);
        liveMarker.bindPopup("📍 Custom Location").openPopup();
        map.setView([lat, lng], 14);
    }
}

// ================== LEGEND ==================
var legend = L.control({position: 'bottomright'});
legend.onAdd = function (map) {
    var div = L.DomUtil.create('div', 'legend');
    div.innerHTML += "<h4>Legend</h4>";
    div.innerHTML += "📍 Live Location<br>";
    div.innerHTML += "<img src='https://unpkg.com/leaflet@1.9.3/dist/images/marker-icon.png' style='width:18px;vertical-align:middle;margin-right:5px;'> Accident<br>";
    div.innerHTML += "<img src='https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png' style='width:18px;vertical-align:middle;margin-right:5px;'> Hospital";
    return div;
};
legend.addTo(map);
</script>
</body>
</html>
