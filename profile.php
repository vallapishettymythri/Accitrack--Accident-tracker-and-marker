<?php
session_start();
include('conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM tbl_registered WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $update = $conn->prepare("UPDATE tbl_registered SET name=?, email=?, phone=? WHERE id=?");
    if ($update->execute([$name, $email, $phone, $user_id])) {
        header("Location: profile.php?success=1");
        exit();
    } else {
        header("Location: profile.php?error=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #243949, #517fa4);
            color: #333;
        }

        /* Centering container considering sidebar */
        .main-container {
            margin-left: 220px; /* space for sidebar */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .profile-card {
            width: 450px;
            background: #ffffff;
            padding: 35px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            animation: fadeIn 0.5s ease;
        }

        .profile-card h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: #517fa4;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #517fa4;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #dcdcdc;
            font-size: 15px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #517fa4;
            box-shadow: 0 0 6px rgba(81,127,164,0.3);
            outline: none;
        }

        .btn-save {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #517fa4, #6a92ff);
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            transition: 0.3s;
            cursor: pointer;
        }

        .btn-save:hover {
            background: linear-gradient(to right, #436d91, #527ef7);
            box-shadow: 0 4px 12px rgba(81,127,164,0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<div class="main-container">
    <div class="profile-card">
        <h2>My Profile</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" class="form-control" 
                       value="<?= htmlspecialchars($user['phone']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <button type="submit" class="btn-save">Save Changes</button>
        </form>
    </div>
</div>

<?php include('popup.php'); ?>

</body>
</html>
