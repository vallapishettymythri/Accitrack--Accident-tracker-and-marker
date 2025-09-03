<?php
session_start();
require 'vendor/autoload.php'; // Path to PHPMailer autoload
include('./conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in");
}

$user_id = $_SESSION['user_id'];
$lat = $_POST['lat'] ?? '';
$lng = $_POST['lng'] ?? '';

if (!$lat || !$lng) {
    exit("Location not received");
}

// Fetch ONLY the favorite contact (assuming you have a column 'is_favorite')
$stmt = $conn->prepare("SELECT name, email FROM emergency_contacts 
                        WHERE user_id = :uid AND is_favorite = 1 LIMIT 1");
$stmt->execute([':uid' => $user_id]);
$favorite = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$favorite || empty($favorite['email'])) {
    exit("No favorite contact found with email");
}

// Setup PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // SMTP Settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'yourgmail@gmail.com'; // Change to your Gmail
    $mail->Password   = 'your-app-password';   // Use Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('yourgmail@gmail.com', 'AcciTrack SOS');

    // Email content
    $googleMapsLink = "https://www.google.com/maps?q={$lat},{$lng}";
    $mail->isHTML(true);
    $mail->Subject = "🚨 SOS Alert! Live Location Shared";
    $mail->Body    = "Hi {$favorite['name']},<br><br>
                      An SOS alert has been triggered.<br><br>
                      Live Location: <a href='{$googleMapsLink}'>Click here</a><br>
                      Latitude: {$lat}<br>
                      Longitude: {$lng}<br><br>
                      Please respond immediately.";

    $mail->addAddress($favorite['email'], $favorite['name']);
    $mail->send();

    echo "🚨 SOS Email sent to your favorite contact!";
} catch (Exception $e) {
    echo "Failed to send email: {$mail->ErrorInfo}";
}
?>
