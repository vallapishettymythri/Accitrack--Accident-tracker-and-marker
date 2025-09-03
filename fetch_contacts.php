<?php
session_start();
include('./conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM emergency_contacts WHERE user_id = :user_id ORDER BY is_favorite DESC, name ASC");
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($contacts)) {
    echo "<tr><td colspan='7'>No Emergency Contacts Added Yet</td></tr>";
} else {
    foreach ($contacts as $row) {
        $id = $row['id'];
        $name = htmlspecialchars($row['name']);
        $phone = htmlspecialchars($row['phone']);
        $email = htmlspecialchars($row['email'] ?? '');
        $relation = htmlspecialchars($row['relation']);
        $is_favorite = $row['is_favorite'];

        echo "<tr>
            <td><i class='fa ".($is_favorite ? "fa-star favorite" : "fa-star not-favorite")."' onclick='toggleFavorite($id)'></i></td>
            <td>$name</td>
            <td>$phone</td>
            <td>$email</td>
            <td>$relation</td>
            <td><a href='tel:$phone' class='btn btn-success btn-sm'>Call</a></td>
            <td>
                <button class='btn btn-primary btn-sm' onclick=\"editContact($id, '$name', '$phone', '$email', '$relation')\"><i class='fa fa-edit'></i></button>
                <button class='btn btn-danger btn-sm' onclick='deleteContact($id)'><i class='fa fa-trash'></i></button>
            </td>
        </tr>";
    }
}
?>
