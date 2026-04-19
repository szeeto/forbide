<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "pustaka";

$babi = mysqli_connect($host, $username, $password, $database);
if (!$babi) {
    echo "babi lu";
}
