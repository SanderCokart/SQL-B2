<?php
include_once 'db.inc.php';

$id = $_POST['ID'] ?? '';

if (isset($_POST['ID'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM `verjaardagen` WHERE ID = ?;");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

$conn->close();
header("Location: ../index.php?submit=succes");
