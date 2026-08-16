<?php

$conn = mysqli_connect("localhost", "root", "duch", "fire_reporting");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>