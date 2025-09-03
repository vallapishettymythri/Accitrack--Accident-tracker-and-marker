<?php
session_start();
include("./conn/conn.php");

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in");
}

$user_id = $_SESSION['user_id'];
$id = intval($_POST['id'] ?? 0);

if ($id > 0) {
    // Toggle favorite using PDO
    $stmt = $conn->prepare("
        UPDATE emergency_contacts
        SET is_favorite = CASE WHEN is_favorite = 1 THEN 0 ELSE 1 END
        WHERE id = :id AND user_id = :user_id
    ");
    $stmt->execute([
        ':id' => $id,
        ':user_id' => $user_id
    ]);
    echo "Favorite toggled";
} else {
    echo "Invalid contact ID";
}
?>
