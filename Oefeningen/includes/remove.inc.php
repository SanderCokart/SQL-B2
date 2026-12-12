<?php
include_once 'db.inc.php';

$id = $_POST['id'] ?? '';

if (isset($_POST['id'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM `songs` WHERE ID = ?;");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    }

    $conn->close();
    header("Location: ../index.php?submit=succes");
