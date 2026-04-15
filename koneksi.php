<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "kampus";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_erorr){
    die("koneksi gagal". $conn->connect_eror);
}