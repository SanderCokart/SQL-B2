<?php
include_once 'db.inc.php';

$id = $_POST['id'] ?? '';
$artistName = $_POST['artistName'] ?? '';
$songName = $_POST['songName'] ?? '';

if (isset($_POST['id'], $_POST['artistName'], $_POST['songName'])) {
    $stmt = mysqli_prepare($conn, "UPDATE songs SET Artist = ?, Title = ? WHERE ID = ?;");
    mysqli_stmt_bind_param($stmt, "ssi", $artistName, $songName, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
$conn->close();
header("Location: ../index.php?submit=succes");
