<?php 
    $server = "localhost";
    $username = "root";
    $password = "12345";
    $database = "kisi_uas";

    $conn = new mysqli($server, $username, $password, $database);

    if($conn->connect_error) {
        die("Koneksi Error");
    }
?>