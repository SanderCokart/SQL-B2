<?php
include_once 'db.inc.php';

// DEFINES title & artist from HTML form
$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$birthDay = $_POST['birthDay'] ?? '';

if (isset($_POST['firstName']) && isset($_POST['lastName']) && isset($_POST['birthDay'])) {
// INSERTING DATA INTO TABLE songs
$stmt = mysqli_prepare($conn, "INSERT INTO verjaardagen (firstName, lastName, birthDay) VALUES (?, ?, ?);");
mysqli_stmt_bind_param($stmt, "sss", $firstName, $lastName, $birthDay);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
}

// RETURNS USER TO FRONT PAGE
$conn->close();
header("Location: ../index.php?submit=succes");
