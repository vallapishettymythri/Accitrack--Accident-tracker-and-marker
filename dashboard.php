<?php 
session_start();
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
    <title>AcciTrack+ | Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background-image: linear-gradient(to right, #243949 0%, #517fa4 100%);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        .main {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            text-align: center;
        }

        h1 {
            color: #fff;
            font-size: 44px;
            margin-bottom: 8px;
            text-shadow: 0 3px 6px rgba(0,0,0,0.3);
        }

        p.subtitle {
            color: #e0e0e0;
            font-size: 18px;
            margin-bottom: 50px;
        }

        .card-container {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }

        .dashboard-card {
            width: 280px;
            height: 200px;
            border-radius: 18px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: 0.4s ease;
            animation: fadeInUp 0.8s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 18px 35px rgba(0,0,0,0.3);
        }

        .dashboard-card i {
            font-size: 50px;
            margin-bottom: 15px;
        }

        /* Card Colors */
        .card-contacts {
            background: linear-gradient(135deg, #ff6b6b, #d63031);
        }
        .card-hospitals {
            background: linear-gradient(135deg, #74b9ff, #0984e3);
        }

        .dashboard-card a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            margin-top: 8px;
            display: inline-block;
            transition: 0.3s;
        }
        .dashboard-card a:hover {
            text-decoration: underline;
        }

        /* Fade-in Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<div class="main">
    <h1>Welcome to Dashboard</h1>
    <p class="subtitle">Quick access to your important sections</p>

    <div class="card-container">
        <!-- Emergency Contacts Card -->
        <div class="dashboard-card card-contacts">
            <i class="fa fa-phone"></i>
            <h4>Emergency Contacts</h4>
            <a href="emergency_contacts.php">View Contacts</a>
        </div>

        <!-- Hospitals Card -->
        <div class="dashboard-card card-hospitals">
            <i class="fa fa-hospital"></i>
            <h4>Hospitals</h4>
            <a href="hospitals.php">View Hospitals</a>
        </div>
    </div>
</div>

</body>
</html>
