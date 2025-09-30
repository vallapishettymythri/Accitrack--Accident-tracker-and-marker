<?php
include('./conn/conn.php');
session_start(); // ✅ Required for auto-login

$error = "";

if (isset($_POST['btnregister'])) {
    $name     = $_POST['name'];
    $phone    = $_POST['phone'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $cpass    = $_POST['confirm_password'];

    if ($password !== $cpass) {
        $error = "Passwords do not match";
    } else {
        // Check if email or phone exists
        $stmt = $conn->prepare("SELECT * FROM tbl_registered WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $phone]);

        if ($stmt->rowCount() > 0) {
            $error = "Already Registered with this Email or Phone";
        } else {
            // Insert new user
            $insert = $conn->prepare("INSERT INTO tbl_registered (fullname, phone, email, password) VALUES (?, ?, ?, ?)");
            if ($insert->execute([$name, $phone, $email, $password])) {

                // ✅ Auto-login: fetch last inserted ID and start session
                $user_id = $conn->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $name;

                // ✅ Redirect to dashboard
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Registration failed, please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Road Accident Tracker</title>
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

        .register-box {
            background: #fff;
            width: 400px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            position: relative;
        }

        .register-box h2 {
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

        .register-btn {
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

        .register-btn:hover {
            background: #3b6387;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .login-link a {
            color: #517fa4;
            text-decoration: none;
        }

        .login-link a:hover {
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
            .register-box {
                width: 90%;
                padding: 25px;
            }

            .register-btn {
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
            .register-box {
                padding: 20px;
            }

            .register-box h2 {
                font-size: 20px;
            }

            .form-group label {
                font-size: 13px;
            }

            .form-group input {
                font-size: 13px;
                padding: 8px;
            }

            .register-btn {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>

    <script>
        function validateForm() {
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;
            if (password !== confirmPassword) {
                document.getElementById("client-error").innerText = "Passwords do not match.";
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<a href="homepage.php" class="home-btn" title="Home">
    <svg viewBox="0 0 24 24">
        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
    </svg>
</a>

<form class="register-box" method="POST" onsubmit="return validateForm();">
    <h2>Create Account</h2>

    <?php if (!empty($error)) echo "<div class='error-message'>$error</div>"; ?>
    <div class="error-message" id="client-error"></div>

    <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required />
    </div>

    <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" name="phone" id="phone" required />
    </div>

    <div class="form-group">
        <label for="email">Email ID</label>
        <input type="email" name="email" id="email" required />
    </div>

    <div class="form-group">
        <label for="password">Create Password</label>
        <input type="password" name="password" id="password" required />
    </div>

    <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required />
    </div>

    <button class="register-btn" type="submit" name="btnregister">Register</button>

    <div class="login-link">
        Already have an account? <a href="signin.php">Login here</a>
    </div>
</form>

</body>
</html>
