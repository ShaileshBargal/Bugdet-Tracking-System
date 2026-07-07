<?php
$db = mysqli_connect('localhost', 'root', '', 'registration');
if (!$db) {
    echo "Connection failed: " . mysqli_connect_error();
    exit(1);
}
echo "Connected successfully";
?>
