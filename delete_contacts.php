<?php
session_start();
include("./conn/conn.php");

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in");
}

$user_id = $_SESSION['user_id'];
$id = intval($_POST['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM emergency_contacts WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        ':id' => $id,
        ':user_id' => $user_id
    ]);
    echo "Contact deleted";
} else {
    echo "Invalid contact ID";
}
?>
