<?php
$server = "localhost";
$pengguna = "root";
$password = "";
$database   = "db_sean"; 

$koneksi = mysqli_connect($server,$pengguna,$password,$database);
if (!$koneksi){
    echo "koneksi Error : ".mysqli_error($koneksi);
}
