<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AcciTrack | Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #283e51, #485563);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .home-container {
            background: #fff;
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .home-container h1 {
            font-size: 32px;
            color: #243949;
            margin-bottom: 15px;
        }

        .home-container p {
            font-size: 15px;
            color: #444;
            margin-bottom: 30px;
        }

        .button-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 26px;
            font-size: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background-color: #517fa4;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #3a6385;
            transform: scale(1.05);
        }

        @media (max-width: 480px) {
            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="home-container">
        <h1>Welcome to AcciTrack</h1>
        <p>Track, Report, and Stay Informed about Road Accidents in Your City.</p>

        <div class="button-group">
            <a href="register.php" class="btn">Register</a>
            <a href="signin.php" class="btn">Sign In</a>
        </div>
    </div>
</body>
</html>
