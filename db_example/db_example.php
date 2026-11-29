<?php 

    $connection = mysqli_connect("localhost", "user", "1234", "database");
    if(!$connection) {
        die("Подключение не удалось " . mysqli_connect_error());
    }

?>