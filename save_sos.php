<?php
session_start();
include('./conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in");
}

$user_id = $_SESSION['user_id'];
$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;
$cancel = isset($_POST['cancel']);

// Optional: Save to sos_history table if you have one
if ($cancel) {
    echo "SOS Cancelled";
    exit;
}

if (!$lat || !$lng) {
    exit("No location");
}

// 1. Fetch all emergency contact emails for this user
$stmt = $conn->prepare("SELECT name, email FROM emergency_contacts WHERE user_id = :user_id AND email IS NOT NULL AND email != ''");
$stmt->execute([':user_id' => $user_id]);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($contacts)) {
    exit("No contacts with email to notify.");
}

// 2. Send email to each contact
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // SMTP Settings (Use Gmail or your SMTP)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; 
    $mail->SMTPAuth = true;
    $mail->Username = 'your_email@gmail.com'; // replace with your Gmail
    $mail->Password = 'your_app_password'; // use an App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your_email@gmail.com', 'AcciTrack SOS');

    $googleMapsLink = "https://www.google.com/maps?q=$lat,$lng";
    $subject = "🚨 SOS Alert from AcciTrack";
    $body = "
        <p><b>Emergency!</b></p>
        <p>The user has triggered an SOS alert. Their current location is:</p>
        <p><a href='$googleMapsLink'>$googleMapsLink</a></p>
        <p>Please reach out immediately.</p>
    ";

    foreach ($contacts as $c) {
        if (!empty($c['email'])) {
            $mail->addAddress($c['email'], $c['name']);
        }
    }

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;

    $mail->send();
    echo "SOS emails sent!";
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
?>
