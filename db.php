<?php
$server="localhost";
$user="root";
$pass="";
$dbname="test_17_july";

$conn = new mysqli($server,$user,$pass,$dbname);
if(!$conn){
    echo "not connected";
}
?>