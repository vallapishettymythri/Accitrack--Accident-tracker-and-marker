<?php
include('./conn/conn.php');
session_start();

$message = "";

if (isset($_POST['reset'])) {
    $email = $_POST['email'];

    // Check if email exists in db
    $stmt = $conn->prepare("SELECT * FROM tbl_registered WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        // In real apps: send email with reset link
        // For now: simple password reset (demo)
        $newPassword = substr(str_shuffle("abcdefghijklmnopqrstuvwxyz0123456789"), 0, 8);
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE tbl_registered SET password = ? WHERE email = ?");
        $update->execute([$hashed, $email]);

        $message = "✅ Your new password is: <b>$newPassword</b><br> (Please change after login)";
    } else {
        $message = "❌ Email not found in records!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <style>
    body {font-family: Arial; background:#f2f2f2; display:flex; justify-content:center; align-items:center; height:100vh;}
    .box {background:white; padding:25px; border-radius:10px; width:350px; box-shadow:0 4px 12px rgba(0,0,0,0.2);}
    input {width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px;}
    button {width:100%; padding:10px; background:#517fa4; color:white; border:none; border-radius:6px; cursor:pointer;}
    button:hover {background:#3b6387;}
    .msg {margin-top:15px; text-align:center; font-size:14px;}
  </style>
</head>
<body>
  <div class="box">
    <h2>Forgot Password</h2>
    <form method="POST">
      <input type="email" name="email" placeholder="Enter your registered email" required>
      <button type="submit" name="reset">Reset Password</button>
    </form>
    <div class="msg"><?= $message ?></div>
    <p style="text-align:center; margin-top:10px;"><a href="signin.php">Back to Sign In</a></p>
  </div>
</body>
</html>
