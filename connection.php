<?php

    $database= new mysqli("localhost","root","","DAS");
    if ($database->connect_error){
        die("Connection failed:  ".$database->connect_error);
    }

?>