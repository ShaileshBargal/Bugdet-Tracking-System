<?php
$db = mysqli_connect('localhost:3307', 'root', '', 'registration');
if (!$db) {
    echo "Connection failed: " . mysqli_connect_error();
    exit(1);
}
echo "Connected successfully";
?>
