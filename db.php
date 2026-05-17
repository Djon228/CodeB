<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
};

    $pdo = new PDO(
        "mysql:host=127.0.1.17;dbname=b_modul;charset=utf8",
        "root",
        "",
    );
require_once "functions.php";