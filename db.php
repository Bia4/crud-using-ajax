<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "employee_dashboard"
);

if($conn->connect_error){
    die("Connection Failed");
}
?>