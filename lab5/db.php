<?php
$mysql = new mysqli("127.0.0.1", "root", "root", "lab5_svinki", 8889);

if ($mysql->connect_error) {
    die("Не удалось подключиться к базе данных");
}

$mysql->set_charset("utf8mb4");
