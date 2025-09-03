<?php
include('../conn/conn.php');

if (isset($_GET['mark'])) {
    $mark = $_GET['mark'];

    try {
        // Begin transaction for safety
        $conn->beginTransaction();

        // Delete related user_mark links first
        $stmt1 = $conn->prepare("DELETE FROM tbl_user_marks WHERE mark_id = :mark_id");
        $stmt1->execute([':mark_id' => $mark]);

        // Then delete the mark itself
        $stmt2 = $conn->prepare("DELETE FROM tbl_mark WHERE tbl_mark_id = :mark_id");
        $stmt2->execute([':mark_id' => $mark]);

        $conn->commit();

        header("Location: http://localhost/road-accident-map-marker/");
        exit();

    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>
