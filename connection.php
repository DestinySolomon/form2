<?php


$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "my_biz";
$db_conn = "";


$mysqli = mysqli_connect(
$db_host,
$db_user,
$db_pass,
$db_name);

if($mysqli){
    echo "connected to the database";
}