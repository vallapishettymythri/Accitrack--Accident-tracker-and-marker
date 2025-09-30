<?php
include('./conn/conn.php');
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailOrPhone = $_POST['email_or_phone'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM tbl_registered WHERE email = ? OR phone = ?");
    $stmt->execute([$emailOrPhone, $emailOrPhone]);

    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user['password'] === $password) {
              $_SESSION['user_id'] = $user['id']; // assuming primary key is 'id'
            $_SESSION['username'] = $user['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Wrong password. Please try again.";
        }
    } else {
        $error = "No user found with that email or phone.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Road Accident Tracker</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');

        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-image: linear-gradient(to right, #243949, #517fa4);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: #fff;
            width: 400px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            position: relative;
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }

        .login-btn {
            width: 100%;
            padding: 10px;
            background: #517fa4;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .login-btn:hover {
            background: #3b6387;
        }

        .register-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .register-link a {
            color: #517fa4;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .home-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            width: 28px;
            height: 28px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .home-btn:hover {
            transform: scale(1.2);
        }

        .home-btn svg {
            width: 100%;
            height: 100%;
            fill: #ffffff;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 10px;
            font-size: 14px;
        }

        /* ===== Mobile & Tablet Responsiveness ===== */
        @media (max-width: 768px) {
            .login-box {
                width: 90%;
                padding: 25px;
            }

            .login-btn {
                font-size: 15px;
                padding: 12px;
            }

            .form-group input {
                padding: 10px;
                font-size: 14px;
            }

            .home-btn {
                top: 15px;
                right: 20px;
                width: 24px;
                height: 24px;
            }
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 20px;
            }

            .login-box h2 {
                font-size: 20px;
            }

            .form-group label {
                font-size: 13px;
            }

            .form-group input {
                font-size: 13px;
                padding: 8px;
            }

            .login-btn {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<a href="homepage.php" class="home-btn" title="Home">
    <svg viewBox="0 0 24 24">
        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
    </svg>
</a>

<form class="login-box" method="POST">
    <h2>Sign In</h2>

    <?php if (!empty($error)) echo "<div class='error-message'>$error</div>"; ?>

    <div class="form-group">
        <label for="email_or_phone">Email or Phone</label>
        <input type="text" name="email_or_phone" id="email_or_phone" required />
    </div>

    <div class="form-group">
        <label for="password">Enter Password</label>
        <input type="password" name="password" id="password" required />
    </div>

    <button class="login-btn" type="submit">Sign In</button>

    <div class="register-link">
<p><a href="forgot_password.php">Forgot Password?</a></p>
        <p>New user? <a href="register.php">Register here</a></p>
    </div>
</form>

</body>
</html>
