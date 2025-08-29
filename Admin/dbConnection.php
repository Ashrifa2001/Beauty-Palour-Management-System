<?php

$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "beauty_system";

// Create connection
$connect = mysqli_connect($host,$dbusername,$dbpassword,$dbname);

if(!$connect)
{
    echo 'Error!!';
}