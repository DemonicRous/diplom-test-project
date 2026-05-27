<?php

    $connect = new mysqli("diplom", "root", "root", "obrazovanie");

    if($connect->connect_error){
        die ("Ошибка подключения к базе данных");
    }

?>