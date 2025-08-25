<?php
$conn = mysqli_connect('localhost', 'root', '', 'patient');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
