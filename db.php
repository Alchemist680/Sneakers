<?php
$link = mysqli_connect('localhost', 'root', '', 'shoes');
if (!$link) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}