<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "php_logic";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (! $conn) {
    die("Connection Error". mysqli_connect_error());
}
echo "Connection Success";
?>