<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "library";//pangan sa database

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error){
        die ("Connection Failed: " . $conn->connect_error);
    }
?>