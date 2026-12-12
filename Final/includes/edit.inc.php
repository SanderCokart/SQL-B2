<?php

include_once 'db.inc.php';

$ID = $_POST['ID'] ?? '';
$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$birthDay = $_POST['birthDay'] ?? '';

if (isset($_POST['ID'])) {
    $stmt = mysqli_prepare($conn, "UPDATE `verjaardagen` SET firstName = ?, lastName = ?, birthDay = ? WHERE ID = ?;");
    mysqli_stmt_bind_param($stmt, "sssi", $firstName, $lastName, $birthDay, $ID);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

$conn->close();
header("Location: ../index.php?submit=succes");
