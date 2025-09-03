<?php
session_start();
include("./conn/conn.php");

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in");
}

$user_id = $_SESSION['user_id'];
$contact_id = $_POST['contact_id'] ?? '';
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$relation = trim($_POST['relation'] ?? '');

if ($name === '' || $phone === '') {
    exit("Name and Phone are required");
}

try {
    if ($contact_id) {
        $stmt = $conn->prepare("
            UPDATE emergency_contacts 
            SET name = :name, phone = :phone, email = :email, relation = :relation
            WHERE id = :id AND user_id = :user_id
        ");
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':relation' => $relation,
            ':id' => $contact_id,
            ':user_id' => $user_id
        ]);
    } else {
        $stmt = $conn->prepare("
            INSERT INTO emergency_contacts (user_id, name, phone, email, relation)
            VALUES (:user_id, :name, :phone, :email, :relation)
        ");
        $stmt->execute([
            ':user_id' => $user_id,
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':relation' => $relation
        ]);
    }
    echo "Contact saved";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
