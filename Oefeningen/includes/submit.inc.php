<?php
include_once 'db.inc.php';

// DEFINES title & artist from HTML form
$title = $_POST['songName'] ?? '';
$artist = $_POST['artistName'] ?? '';

if ($artist != "" && $title != "") {
// INSERTING DATA INTO TABLE songs
$stmt = mysqli_prepare($conn, "INSERT INTO songs (Title, Artist) VALUES (?, ?);");
mysqli_stmt_bind_param($stmt, "ss", $title, $artist);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
}

// RETURNS USER TO FRONT PAGE
header("Location: ../index.php?submit=succes");
$conn->close();
