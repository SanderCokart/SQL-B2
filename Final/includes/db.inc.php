<?php
function checkConn($conn){
    if (!$conn || $conn->connect_error) {
        printf("Connect failed: %s\n", $conn ? $conn->connect_error : mysqli_connect_error());
        exit();
    }
}

    $servername = "127.0.0.1";
    $databasename = "db_level2_opdr1";
    $username = "root";
    $password = "rootpassword";

    $conn = mysqli_connect($servername, $username, $password, $databasename);
    if ($conn) {
        mysqli_set_charset($conn, "utf8mb4");
    }
    checkConn($conn);

?>
