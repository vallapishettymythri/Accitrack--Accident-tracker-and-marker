<?php
session_start();
include("../conn/conn.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../signin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check all required fields
    if (
        isset($_POST['mark_name'], $_POST['mark_long'], $_POST['mark_lat'], $_POST['date'], $_POST['details']) &&
        !empty($_POST['mark_name']) && !empty($_POST['mark_long']) && !empty($_POST['mark_lat']) && !empty($_POST['date']) && !empty($_POST['details'])
    ) {
        $markName = $_POST['mark_name'];
        $markLong = $_POST['mark_long'];
        $markLat = $_POST['mark_lat'];
        $date = $_POST['date'];
        $details = $_POST['details'];
        $userId = $_SESSION['user_id'];

        try {
            // 1. Insert the new mark into tbl_mark
            $stmt = $conn->prepare("
                INSERT INTO tbl_mark (mark_name, mark_long, mark_lat, date, details) 
                VALUES (:mark_name, :mark_long, :mark_lat, :date, :details)
            ");

            $stmt->execute([
                ':mark_name' => $markName,
                ':mark_long' => $markLong,
                ':mark_lat' => $markLat,
                ':date' => $date,
                ':details' => $details
            ]);

            // 2. Get the inserted mark's ID
            $markId = $conn->lastInsertId();

            // 3. Link the mark to the user in tbl_user_marks
            $stmt2 = $conn->prepare("
                INSERT INTO tbl_user_marks (user_id, mark_id) 
                VALUES (:user_id, :mark_id)
            ");
            $stmt2->execute([
                ':user_id' => $userId,
                ':mark_id' => $markId
            ]);

            // 4. Redirect back with success
            header("Location: ../index.php?success=1");
            exit();

        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

    } else {
        echo "
            <script>
                alert('Please fill in all fields!');
                window.location.href = '../index.php';
            </script>
        ";
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
