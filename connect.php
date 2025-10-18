<?php
$host = "localhost";
$username = "root";
$password = "xaarvio17";
$database = "perpustakaan"; 
$port = 1268;

echo "refresh";

$socket = "/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock"; 

$conn = mysqli_connect($host, $username, $password, $database, $port, $socket);

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
