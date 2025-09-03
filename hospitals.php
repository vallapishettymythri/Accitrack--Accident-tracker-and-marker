<?php 
include('sidebar.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AcciTrack+ | Hospitals in Hyderabad</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
    * { font-family: 'Poppins', sans-serif; }
    body {
      background: linear-gradient(to right, #243949 0%, #517fa4 100%);
    }
    .main { display: flex; justify-content: center; padding: 30px; }
    .container-box {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 1000px;
      box-shadow: rgba(0,0,0,0.35) 0px 5px 15px;
    }
    .container-box h1 { margin-bottom: 15px; }
    .hospital-list .card { margin-bottom: 15px; }
    .hospital-list .btn-call { background-color: #243949; color: #fff; }
    .hospital-info { margin: 0; }
  </style>
</head>
<body>
  <div class="main">
    <div class="container-box">
      <h1>Hospitals in Hyderabad</h1>
      <hr>
      <div class="hospital-list">

        <?php
          // --- Load hospitals from CSV file ---
          if (($file = fopen("hospitals.csv", "r")) !== FALSE) {
              $header = fgetcsv($file); // get header row
              
              while (($data = fgetcsv($file)) !== FALSE) {
                  $row = array_combine($header, $data);

                  $name     = $row['Hospital Name'] ?? '';
                  $type     = $row['Type'] ?? '';
                  $special  = $row['Specialty'] ?? '';
                  $location = $row['Location'] ?? '';
                  $beds     = $row['Beds'] ?? '';
                  $contact  = $row['Contact Info'] ?? '';
                  ?>
                  
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title"><?= htmlspecialchars($name) ?></h5>
                      <?php if(!empty($type)): ?><p class="hospital-info"><strong>Type:</strong> <?= htmlspecialchars($type) ?></p><?php endif; ?>
                      <?php if(!empty($special)): ?><p class="hospital-info"><strong>Specialty:</strong> <?= htmlspecialchars($special) ?></p><?php endif; ?>
                      <?php if(!empty($location)): ?><p class="hospital-info"><strong>Location:</strong> <?= htmlspecialchars($location) ?></p><?php endif; ?>
                      <?php if(!empty($beds)): ?><p class="hospital-info"><strong>Beds:</strong> <?= htmlspecialchars($beds) ?></p><?php endif; ?>
                      
                      <?php if (!empty($contact)): ?>
                        <button class="btn btn-sm btn-call" onclick="window.location='tel:<?= htmlspecialchars($contact) ?>'">
                          Call: <?= htmlspecialchars($contact) ?>
                        </button>
                      <?php endif; ?>
                    </div>
                  </div>
                  
              <?php }
              fclose($file);
          }

          // --- Add manually written hospitals (the ones you pasted) ---
          $manualHospitals = [
              [
                  "Hospital Name" => "Osmania General Hospital (Government)",
                  "Type" => "Government",
                  "Specialty" => "",
                  "Location" => "Afzal Gunj, Hyderabad, Telangana",
                  "Beds" => "1168",
                  "Contact Info" => "040-24568000"
              ],
              [
                  "Hospital Name" => "Fernandez Hospital (Women’s Hospital)",
                  "Type" => "Private",
                  "Specialty" => "Maternity",
                  "Location" => "Bogulkunta / Hyderguda, Hyderabad",
                  "Beds" => "",
                  "Contact Info" => ""
              ],
              [
                  "Hospital Name" => "Basavatarakam Indo American Cancer Hospital",
                  "Type" => "Private",
                  "Specialty" => "Cancer Care",
                  "Location" => "Banjara Hills, Hyderabad",
                  "Beds" => "",
                  "Contact Info" => ""
              ],
              [
                  "Hospital Name" => "Apollo Hospitals – Jubilee Hills",
                  "Type" => "Private",
                  "Specialty" => "Multispecialty, Emergency",
                  "Location" => "Jubilee Hills, Hyderabad",
                  "Beds" => "",
                  "Contact Info" => "040-23607777"
              ],
          ];

          foreach ($manualHospitals as $h) { ?>
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($h['Hospital Name']) ?></h5>
                  <?php if(!empty($h['Type'])): ?><p class="hospital-info"><strong>Type:</strong> <?= htmlspecialchars($h['Type']) ?></p><?php endif; ?>
                  <?php if(!empty($h['Specialty'])): ?><p class="hospital-info"><strong>Specialty:</strong> <?= htmlspecialchars($h['Specialty']) ?></p><?php endif; ?>
                  <?php if(!empty($h['Location'])): ?><p class="hospital-info"><strong>Location:</strong> <?= htmlspecialchars($h['Location']) ?></p><?php endif; ?>
                  <?php if(!empty($h['Beds'])): ?><p class="hospital-info"><strong>Beds:</strong> <?= htmlspecialchars($h['Beds']) ?></p><?php endif; ?>
                  <?php if (!empty($h['Contact Info'])): ?>
                    <button class="btn btn-sm btn-call" onclick="window.location='tel:<?= htmlspecialchars($h['Contact Info']) ?>'">
                      Call: <?= htmlspecialchars($h['Contact Info']) ?>
                    </button>
                  <?php endif; ?>
                </div>
              </div>
          <?php } ?>

      </div>
    </div>
  </div>
</body>
</html>
